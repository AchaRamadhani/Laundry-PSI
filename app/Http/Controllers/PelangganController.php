<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Support\LaundryOptions;
use App\Support\LaundryPeriod;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        [$bulan, $tahun, $awalBulan, $akhirBulan, $namaBulan] = $this->periode($request);
        $paketId = $request->query('layanan');
        $serviceNames = LaundryOptions::serviceNamesForFilter(is_string($paketId) ? $paketId : null);

        $filterTransaksi = function (Builder $query) use ($awalBulan, $akhirBulan, $paketId, $serviceNames) {
            $query->whereBetween('tanggal_masuk', [$awalBulan->toDateString(), $akhirBulan->toDateString()]);
            if (is_numeric($paketId)) {
                $query->whereHas('detailTransaksi', function (Builder $detailQuery) use ($paketId) {
                    $detailQuery->where('paket_laundry_id', $paketId);
                });
            } elseif ($serviceNames !== []) {
                $query->whereHas('detailTransaksi.paketLaundry', function (Builder $packageQuery) use ($serviceNames) {
                    $packageQuery->whereIn(DB::raw('LOWER(nama_paket)'), $serviceNames);
                });
            }
        };

        $totalPelanggan = Pelanggan::query()->count();
        $pelangganBulanIni = Transaksi::query()
            ->whereBetween('tanggal_masuk', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
            ->distinct()
            ->count('pelanggan_id');
        $transaksiPertama = DB::table('transaksi')
            ->select('pelanggan_id')
            ->selectRaw('MIN(tanggal_masuk) as tanggal_pertama')
            ->groupBy('pelanggan_id');
        $pelangganBaru = DB::query()
            ->fromSub($transaksiPertama, 'transaksi_pertama')
            ->whereBetween('tanggal_pertama', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
            ->count();
        $pelangganBertransaksiSampaiAkhir = DB::query()
            ->fromSub($transaksiPertama, 'transaksi_pertama')
            ->where('tanggal_pertama', '<=', $akhirBulan->toDateString())
            ->count();
        $cucianBerjalan = Transaksi::query()
            ->whereBetween('tanggal_masuk', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
            ->whereNotIn(DB::raw('LOWER(TRIM(status_cucian))'), ['selesai', 'diambil'])
            ->count();
        $belumBertransaksi = max(0, $totalPelanggan - $pelangganBertransaksiSampaiAkhir);
        $pernahBertransaksi = max(0, $pelangganBertransaksiSampaiAkhir - $pelangganBulanIni);

        $statusRingkasan = collect([
            ['label' => 'Aktif '.$namaBulan[$bulan], 'jumlah' => $pelangganBulanIni, 'warna' => '#378bf4'],
            ['label' => 'Pernah sebelumnya', 'jumlah' => $pernahBertransaksi, 'warna' => '#36b86c'],
            ['label' => 'Belum bertransaksi hingga '.$namaBulan[$bulan], 'jumlah' => $belumBertransaksi, 'warna' => '#ff9b28'],
        ])->map(fn ($item) => (object) $item);
        $jumlahSegment = $statusRingkasan->sum('jumlah');
        $sudut = 0;
        foreach ($statusRingkasan as $segment) {
            $segment->mulai = $sudut;
            $sudut += $jumlahSegment ? ($segment->jumlah / $jumlahSegment) * 360 : 0;
            $segment->akhir = $sudut;
        }

        $search = trim((string) $request->query('search', ''));
        $query = Pelanggan::query()
            ->withCount(['transaksi as jumlah_transaksi' => $filterTransaksi])
            ->withCount(['transaksi as cucian_berjalan' => function (Builder $transactionQuery) use ($filterTransaksi) {
                $filterTransaksi($transactionQuery);
                $transactionQuery->whereNotIn(DB::raw('LOWER(TRIM(status_cucian))'), ['selesai', 'diambil']);
            }])
            ->withMax(['transaksi as transaksi_terakhir' => $filterTransaksi], 'tanggal_masuk');

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('no_telp', 'like', "%{$search}%");
            });
        }

        $pelanggan = $query->orderByDesc('transaksi_terakhir')
            ->orderBy('nama_pelanggan')
            ->paginate(10)
            ->withQueryString();
        $aktivitas = $this->aktivitasTerbaru($awalBulan, $akhirBulan);

        return view('pelanggan.index', compact(
            'pelanggan', 'totalPelanggan', 'pelangganBulanIni', 'pelangganBaru',
            'cucianBerjalan', 'statusRingkasan', 'jumlahSegment', 'bulan', 'tahun',
            'namaBulan', 'search', 'paketId', 'aktivitas'
        ));
    }

    public function show(Pelanggan $pelanggan): View
    {
        $jumlahTransaksi = $pelanggan->transaksi()->count();
        $pelanggan->load(['transaksi' => fn ($query) => $query
            ->with('detailTransaksi.paketLaundry')
            ->orderByDesc('tanggal_masuk')
            ->limit(10)]);

        return view('pelanggan.show', compact('pelanggan', 'jumlahTransaksi'));
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $request->merge([
            'no_telp' => preg_replace('/\D+/', '', (string) $request->input('no_telp', '')) ?? '',
        ]);

        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_telp' => [
                'required',
                'digits_between:10,13',
                'regex:/\A08[0-9]{8,11}\z/',
                Rule::unique('pelanggan', 'no_telp')->ignore($pelanggan->id),
            ],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.digits_between' => 'Nomor telepon harus terdiri dari 10 sampai 13 angka.',
            'no_telp.regex' => 'Nomor telepon harus diawali 08 dan berisi maksimal 13 digit.',
            'no_telp.unique' => 'Nomor telepon sudah digunakan pelanggan lain.',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        if ($pelanggan->transaksi()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function aktivitas(): View
    {
        $aktivitas = Transaksi::query()
            ->with(['pelanggan', 'detailTransaksi.paketLaundry'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('pelanggan.aktivitas', compact('aktivitas'));
    }

    /**
     * @return array{
     *     0: int,
     *     1: int,
     *     2: Carbon,
     *     3: Carbon,
     *     4: array<int, string>
     * }
     */
    private function periode(Request $request): array
    {
        return LaundryPeriod::resolve($request);
    }

    /**
     * @return EloquentCollection<int, Transaksi>
     */
    private function aktivitasTerbaru(Carbon $awalBulan, Carbon $akhirBulan): EloquentCollection
    {
        return Transaksi::query()
            ->with('pelanggan')
            ->whereBetween('created_at', [
                $awalBulan->copy()->startOfDay(),
                $akhirBulan->copy()->endOfDay(),
            ])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function (Transaksi $transaksi): Transaksi {
                $aktivitas = match (strtolower($transaksi->status_cucian)) {
                    'selesai' => 'Pesanan selesai',
                    'diambil' => 'Cucian telah diambil',
                    default => 'Transaksi cucian dibuat',
                };

                $transaksi->setAttribute('aktivitas', $aktivitas);

                return $transaksi;
            });
    }
}
