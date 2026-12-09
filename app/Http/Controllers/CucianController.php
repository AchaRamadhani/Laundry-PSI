<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\PaketLaundry;
use App\Models\Pelanggan;
use App\Models\StatusLaundry;
use App\Models\Transaksi;
use App\Support\LaundryDateFormatter;
use App\Support\LaundryOptions;
use App\Support\LaundryPeriod;
use App\Support\LaundryProgress;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CucianController extends Controller
{
    private const STATUS_COLORS = [
        'antrean' => '#67b5f6',
        'antrian' => '#67b5f6',
        'diproses' => '#ff9d22',
        'proses' => '#ff9d22',
        'dicuci' => '#3185ef',
        'dikeringkan' => '#20b8bf',
        'pengeringan' => '#20b8bf',
        'disetrika' => '#f2a21c',
        'selesai' => '#7552e8',
        'diambil' => '#55b96d',
    ];

    private const STATUS_LABELS = [
        'antrean' => 'Antrean',
        'antrian' => 'Antrean',
        'diproses' => 'Diproses',
        'proses' => 'Diproses',
        'dicuci' => 'Dicuci',
        'dikeringkan' => 'Dikeringkan',
        'pengeringan' => 'Dikeringkan',
        'disetrika' => 'Disetrika',
        'selesai' => 'Selesai',
        'diambil' => 'Diambil',
    ];

    public function index(Request $request): View
    {
        [$bulan, $tahun, $awalBulan, $akhirBulan, $namaBulan] = LaundryPeriod::resolve($request);

        $periode = Transaksi::query()->whereBetween('tanggal_masuk', [
            $awalBulan->toDateString(),
            $akhirBulan->toDateString(),
        ]);

        $totalCucian = (clone $periode)->count();
        $sedangDiproses = (clone $periode)
            ->whereNotIn(DB::raw('LOWER(TRIM(status_cucian))'), ['selesai', 'diambil'])
            ->count();
        $totalSelesai = (clone $periode)
            ->whereRaw('LOWER(TRIM(status_cucian)) = ?', ['selesai'])
            ->count();
        $totalDiambil = (clone $periode)
            ->whereRaw('LOWER(TRIM(status_cucian)) = ?', ['diambil'])
            ->count();

        $statusRingkasanMentah = (clone $periode)
            ->selectRaw('LOWER(TRIM(status_cucian)) as status_key, COUNT(*) as jumlah')
            ->groupBy(DB::raw('LOWER(TRIM(status_cucian))'))
            ->get();

        $statusRingkasan = $statusRingkasanMentah
            ->groupBy(fn ($item): string => LaundryProgress::normalizeStatus((string) $item->getAttribute('status_key')))
            ->map(function ($items, string $statusKey) {
                $item = (object) [
                    'status_key' => $statusKey,
                    'jumlah' => $items->sum(fn ($entry): int => (int) $entry->getAttribute('jumlah')),
                ];

                $item->label = self::STATUS_LABELS[$statusKey] ?? ucfirst(str_replace('_', ' ', $statusKey));
                $item->warna = self::STATUS_COLORS[$statusKey] ?? '#9aa4b4';

                return $item;
            })
            ->sortBy('status_key')
            ->values();

        $totalStatus = (float) $statusRingkasan->sum('jumlah');
        $sudut = 0;

        foreach ($statusRingkasan as $item) {
            $jumlah = (float) $item->jumlah;
            $item->mulai = $sudut;

            $sudut += $totalStatus > 0
                ? ($jumlah / $totalStatus) * 360
                : 0;

            $item->akhir = $sudut;
        }

        $query = (clone $periode)->with([
            'pelanggan',
            'admin',
            'detailTransaksi.paketLaundry',
        ]);

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('no_nota', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($customerQuery) use ($search) {
                        $customerQuery->where('nama_pelanggan', 'like', "%{$search}%")
                            ->orWhere('no_telp', 'like', "%{$search}%");
                    });
            });
        }

        $status = strtolower(trim((string) $request->query('status', '')));
        if ($status !== '') {
            $statusAliases = LaundryProgress::statusAliases($status);
            $query->whereIn(DB::raw('LOWER(TRIM(status_cucian))'), $statusAliases);
        }

        $paketId = $request->query('layanan');
        if (is_numeric($paketId)) {
            $query->whereHas('detailTransaksi', function ($detailQuery) use ($paketId) {
                $detailQuery->where('paket_laundry_id', $paketId);
            });
        } else {
            $serviceNames = LaundryOptions::serviceNamesForFilter(is_string($paketId) ? $paketId : null);
            if ($serviceNames !== []) {
                $query->whereHas('detailTransaksi.paketLaundry', function ($packageQuery) use ($serviceNames) {
                    $packageQuery->whereIn(DB::raw('LOWER(nama_paket)'), $serviceNames);
                });
            }
        }

        $cucian = $query
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $aktivitas = $this->aktivitasTerbaru($awalBulan, $akhirBulan);

        return view('cucian.index', compact(
            'bulan', 'tahun', 'namaBulan', 'cucian', 'search',
            'status', 'paketId', 'totalCucian', 'sedangDiproses', 'totalSelesai',
            'totalDiambil', 'statusRingkasan', 'totalStatus', 'aktivitas'
        ));
    }

    public function create(): View
    {
        $paketAktif = PaketLaundry::query()
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->orderBy('nama_paket')
            ->get();
        $selectedCustomerId = old('pelanggan_id');
        $selectedPelanggan = is_numeric($selectedCustomerId)
            ? Pelanggan::query()->withCount('transaksi')->find((int) $selectedCustomerId)
            : null;

        return view('cucian.form', [
            'cucian' => null,
            'selectedPelanggan' => $selectedPelanggan,
            'paketLaundry' => $paketAktif,
            'layananOptions' => LaundryOptions::SERVICES,
            'paketPerLayanan' => $this->paketPerLayanan($paketAktif),
        ]);
    }

    public function searchCustomers(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        if ($search === '') {
            return response()->json(['results' => [], 'message' => 'Masukkan nama pelanggan atau empat digit terakhir nomor telepon.'], 422);
        }

        $isPhoneSearch = preg_match('/^[0-9\s()+-]+$/', $search) === 1;
        $query = Pelanggan::query()->withCount('transaksi');

        if ($isPhoneSearch) {
            $digits = preg_replace('/\D+/', '', $search) ?? '';
            if (strlen($digits) < 4) {
                return response()->json(['results' => [], 'message' => 'Untuk pencarian nomor telepon, masukkan minimal empat digit terakhir.'], 422);
            }

            $query->where('no_telp', 'like', '%'.$digits);
        } else {
            $query->where('nama_pelanggan', 'like', '%'.$search.'%');
        }

        $results = $query
            ->orderBy('nama_pelanggan')
            ->limit(10)
            ->get(['id', 'nama_pelanggan', 'no_telp'])
            ->map(static fn (Pelanggan $pelanggan): array => [
                'id' => $pelanggan->id,
                'nama' => $pelanggan->nama_pelanggan,
                'telepon' => $pelanggan->no_telp,
                'jumlah_transaksi' => (int) $pelanggan->transaksi_count,
            ])
            ->values();

        return response()->json(['results' => $results]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedDataCucianBaru($request);
        $paket = $this->paketPerLayanan(PaketLaundry::query()
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->get())[$validated['layanan']] ?? null;

        if (! $paket) {
            $namaLayanan = LaundryOptions::SERVICES[$validated['layanan']]['nama'];

            return back()
                ->withErrors(['layanan' => "Paket aktif untuk layanan {$namaLayanan} belum tersedia. Tambahkan paket tersebut di menu Paket Laundry terlebih dahulu."])
                ->withInput();
        }

        $subtotal = LaundryOptions::subtotalForPackage(
            $paket->nama_paket,
            $paket->kategori,
            (float) $validated['berat_qty'],
            (float) $paket->harga_mulai,
        );

        $transaksi = DB::transaction(function () use ($validated, $paket, $subtotal) {
            /** @var Pelanggan $pelanggan */
            $pelanggan = ! empty($validated['pelanggan_id'])
                ? Pelanggan::query()->findOrFail($validated['pelanggan_id'])
                : Pelanggan::query()->create([
                    'nama_pelanggan' => $validated['nama_pelanggan'],
                    'no_telp' => $validated['no_telp'],
                ]);

            $transaksi = Transaksi::create([
                'no_nota' => $this->nomorNota($validated['tanggal_masuk']),
                'pelanggan_id' => $pelanggan->id,
                'id_admin' => auth()->id(),
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'estimasi_selesai' => $validated['estimasi_selesai'],
                'total_harga' => $subtotal,
                'status_cucian' => 'antrean',
                'status_pembayaran' => $validated['status_pembayaran'],
                'metode_pembayaran' => $validated['status_pembayaran'] === 'lunas'
                    ? $validated['metode_pembayaran']
                    : null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            DetailTransaksi::create([
                'no_nota' => $transaksi->no_nota,
                'paket_laundry_id' => $paket->id,
                'berat_qty' => $validated['berat_qty'],
                'subtotal' => $subtotal,
            ]);

            StatusLaundry::create([
                'no_nota' => $transaksi->no_nota,
                'id_admin' => auth()->id(),
                'status' => 'antrean',
                'catatan_status' => 'Data cucian baru ditambahkan.',
                'waktu_status' => now(),
            ]);

            return $transaksi;
        });

        return redirect()
            ->route('cucian.index')
            ->with('success', 'Data cucian berhasil ditambahkan.')
            ->with('nota', $transaksi->no_nota);
    }

    public function show(Transaksi $cucian): View
    {
        $cucian->load(['pelanggan', 'detailTransaksi.paketLaundry', 'statusLaundry.admin']);

        return view('cucian.show', compact('cucian'));
    }

    public function edit(Transaksi $cucian): View
    {
        $cucian->load(['detailTransaksi.paketLaundry']);
        $paketTerpakai = $cucian->detailTransaksi->pluck('paket_laundry_id');

        return view('cucian.form', [
            'cucian' => $cucian,
            'pelanggan' => Pelanggan::query()->orderBy('nama_pelanggan')->get(),
            'paketLaundry' => PaketLaundry::query()
                ->where(function ($query) use ($paketTerpakai) {
                    $query->whereRaw('LOWER(status) = ?', ['aktif'])
                        ->orWhereIn('id', $paketTerpakai);
                })
                ->orderBy('nama_paket')
                ->get(),
        ]);
    }

    public function update(Request $request, Transaksi $cucian): RedirectResponse
    {
        $validated = $this->validatedData($request);

        DB::transaction(function () use ($validated, $cucian) {
            $cucian->update([
                'pelanggan_id' => $validated['pelanggan_id'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'estimasi_selesai' => $validated['estimasi_selesai'] ?? null,
                'status_pembayaran' => $validated['status_pembayaran'],
                'metode_pembayaran' => $validated['status_pembayaran'] === 'lunas'
                    ? $validated['metode_pembayaran']
                    : null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $cucian->detailTransaksi()->delete();
            $total = $this->simpanDetail($cucian, $validated);
            $cucian->update(['total_harga' => $total]);
        });

        return redirect()->route('cucian.index')->with('success', 'Data cucian berhasil diperbarui.');
    }

    public function destroy(Transaksi $cucian): RedirectResponse
    {
        $cucian->delete();

        return redirect()->route('cucian.index')->with('success', 'Data cucian berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $this->normalizeDateInputs($request);
        $jumlahLayanan = count((array) $request->input('paket_laundry_id', []));

        $validated = $request->validate([
            'pelanggan_id' => ['required', 'integer', 'exists:pelanggan,id'],
            'tanggal_masuk' => ['required', 'date_format:Y-m-d'],
            'estimasi_selesai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_masuk'],
            'status_pembayaran' => ['required', Rule::in(['lunas', 'belum_lunas'])],
            'metode_pembayaran' => ['nullable', 'required_if:status_pembayaran,lunas', Rule::in(['tunai', 'qris'])],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'paket_laundry_id' => ['required', 'array', 'min:1'],
            'paket_laundry_id.*' => ['required', 'integer', 'exists:paket_laundry,id'],
            'berat_qty' => ['required', 'array', 'size:'.$jumlahLayanan],
            'berat_qty.*' => ['required', 'numeric', 'gt:0'],
        ], [
            'pelanggan_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date_format' => 'Tanggal masuk harus mengikuti format tanggal yang dipilih pada Pengaturan.',
            'estimasi_selesai.date_format' => 'Estimasi selesai harus mengikuti format tanggal yang dipilih pada Pengaturan.',
            'estimasi_selesai.after_or_equal' => 'Estimasi selesai tidak boleh sebelum tanggal masuk.',
            'status_pembayaran.required' => 'Pilih status pembayaran.',
            'status_pembayaran.in' => 'Status pembayaran yang dipilih tidak valid.',
            'metode_pembayaran.required_if' => 'Pilih metode pembayaran jika transaksi sudah lunas.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid.',
            'paket_laundry_id.required' => 'Tambahkan minimal satu layanan.',
            'paket_laundry_id.*.exists' => 'Paket laundry yang dipilih tidak tersedia.',
            'berat_qty.*.gt' => 'Berat atau jumlah harus lebih besar dari nol.',
        ]);

        $paketById = PaketLaundry::query()
            ->whereIn('id', $validated['paket_laundry_id'])
            ->get()
            ->keyBy('id');

        foreach ($validated['paket_laundry_id'] as $index => $paketId) {
            $paket = $paketById->get($paketId);
            $jumlah = (float) $validated['berat_qty'][$index];

            if (! $paket) {
                continue;
            }

            $unit = LaundryOptions::unitForPackage($paket->nama_paket, $paket->kategori);
            if ($unit === 'kg' && $jumlah < 3) {
                throw ValidationException::withMessages([
                    "berat_qty.{$index}" => 'Berat cucian minimal 3 kg.',
                ]);
            }

            if ($unit === 'pcs' && floor($jumlah) !== $jumlah) {
                throw ValidationException::withMessages([
                    "berat_qty.{$index}" => 'Jumlah cucian satuan harus berupa angka pcs utuh.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedDataCucianBaru(Request $request): array
    {
        $this->normalizeDateInputs($request);
        $noTelp = preg_replace('/\D+/', '', (string) $request->input('no_telp', '')) ?? '';
        $request->merge([
            'no_telp' => $noTelp,
        ]);

        $layanan = (string) $request->input('layanan', '');
        $unitLayanan = LaundryOptions::SERVICES[$layanan]['unit'] ?? 'kg';
        $aturanJumlah = $unitLayanan === 'kg'
            ? ['required', 'numeric', 'min:3', 'max:99999']
            : ['required', 'integer', 'min:1', 'max:99999'];
        $uniquePhone = Rule::unique('pelanggan', 'no_telp');
        $selectedCustomerId = filter_var($request->input('pelanggan_id'), FILTER_VALIDATE_INT);
        if ($selectedCustomerId) {
            $existingCustomerId = Pelanggan::query()->whereKey($selectedCustomerId)->value('id');
            if ($existingCustomerId) {
                $uniquePhone->ignore((int) $existingCustomerId);
            }
        }

        return $request->validate([
            'pelanggan_id' => ['nullable', 'integer', 'exists:pelanggan,id'],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_telp' => [
                'required',
                'digits_between:10,13',
                'regex:/\A08[0-9]{8,11}\z/',
                $uniquePhone,
            ],
            'layanan' => ['required', Rule::in(array_keys(LaundryOptions::SERVICES))],
            'berat_qty' => $aturanJumlah,
            'tanggal_masuk' => ['required', 'date_format:Y-m-d'],
            'estimasi_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_masuk'],
            'status_pembayaran' => ['required', Rule::in(['lunas', 'belum_lunas'])],
            'metode_pembayaran' => ['nullable', 'required_if:status_pembayaran,lunas', Rule::in(['tunai', 'qris'])],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.digits_between' => 'Nomor telepon harus berisi 10 sampai 13 angka.',
            'no_telp.regex' => 'Nomor telepon harus diawali 08 dan berisi maksimal 13 digit.',
            'no_telp.unique' => 'Nomor telepon ini sudah terdaftar. Masukkan empat digit terakhir lalu tekan Enter untuk memuat data pelanggan.',
            'pelanggan_id.exists' => 'Data pelanggan yang dipilih tidak ditemukan. Cari kembali dengan empat digit terakhir nomor telepon.',
            'layanan.required' => 'Pilih jenis layanan terlebih dahulu.',
            'layanan.in' => 'Jenis layanan yang dipilih tidak tersedia.',
            'tanggal_masuk.date_format' => 'Tanggal masuk harus mengikuti format tanggal yang dipilih pada Pengaturan.',
            'berat_qty.min' => $unitLayanan === 'kg'
                ? 'Berat cucian minimal 3 kg.'
                : 'Jumlah minimal 1 pcs.',
            'estimasi_selesai.required' => 'Tanggal estimasi selesai wajib diisi.',
            'estimasi_selesai.date_format' => 'Estimasi selesai harus mengikuti format tanggal yang dipilih pada Pengaturan.',
            'estimasi_selesai.after_or_equal' => 'Estimasi selesai tidak boleh sebelum tanggal masuk.',
            'status_pembayaran.required' => 'Pilih status pembayaran.',
            'status_pembayaran.in' => 'Status pembayaran yang dipilih tidak valid.',
            'metode_pembayaran.required_if' => 'Pilih metode pembayaran jika transaksi sudah lunas.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ]);
    }

    private function normalizeDateInputs(Request $request): void
    {
        $request->merge([
            'tanggal_masuk' => LaundryDateFormatter::normalizeInput($request->input('tanggal_masuk')),
            'estimasi_selesai' => LaundryDateFormatter::normalizeInput($request->input('estimasi_selesai')),
        ]);
    }

    /**
     * Cocokkan layanan Figma dengan paket aktif berdasarkan nama atau alias.
     *
     * @param  Collection<int, PaketLaundry>  $paketAktif
     * @return array<string, PaketLaundry|null>
     */
    private function paketPerLayanan(Collection $paketAktif): array
    {
        $hasil = [];

        foreach (LaundryOptions::SERVICES as $key => $layanan) {
            $namaYangCocok = LaundryOptions::serviceNamesForFilter($key);
            $hasil[$key] = $paketAktif->first(
                static fn (PaketLaundry $paket): bool => in_array(
                    strtolower(trim($paket->nama_paket)),
                    $namaYangCocok,
                    true,
                )
            );
        }

        return $hasil;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function simpanDetail(Transaksi $transaksi, array $validated): float
    {
        $paket = PaketLaundry::query()
            ->whereIn('id', $validated['paket_laundry_id'])
            ->get()
            ->keyBy('id');

        $total = 0;
        foreach ($validated['paket_laundry_id'] as $index => $paketId) {
            $jumlah = (float) $validated['berat_qty'][$index];
            $selectedPackage = $paket->get($paketId);
            $subtotal = LaundryOptions::subtotalForPackage(
                $selectedPackage->nama_paket,
                $selectedPackage->kategori,
                $jumlah,
                (float) $selectedPackage->harga_mulai,
            );

            DetailTransaksi::create([
                'no_nota' => $transaksi->no_nota,
                'paket_laundry_id' => $paketId,
                'berat_qty' => $jumlah,
                'subtotal' => $subtotal,
            ]);

            $total += $subtotal;
        }

        return round($total, 2);
    }

    private function nomorNota(string $tanggalMasuk): string
    {
        $prefix = 'GL-'.Carbon::parse($tanggalMasuk)->format('dmy').'-';
        // Ambil akhiran nota sebagai nomor urut untuk tanggal masuk yang dipilih.
        $terakhir = Transaksi::query()
            ->where('no_nota', 'like', $prefix.'%')
            ->orderByDesc('no_nota')
            ->value('no_nota');
        $nomor = $terakhir ? (int) substr($terakhir, -3) + 1 : 1;

        do {
            $nota = $prefix.str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
            $nomor++;
        } while (Transaksi::query()->whereKey($nota)->exists());

        return $nota;
    }

    /**
     * @return Collection<int, \stdClass>
     */
    private function aktivitasTerbaru(Carbon $awalBulan, Carbon $akhirBulan): Collection
    {
        $awalPeriode = $awalBulan->copy()->startOfDay();
        $akhirPeriode = $akhirBulan->copy()->endOfDay();

        $aktivitas = DB::table('status_laundry')
            ->join('transaksi', 'status_laundry.no_nota', '=', 'transaksi.no_nota')
            ->leftJoin('pelanggan', 'transaksi.pelanggan_id', '=', 'pelanggan.id')
            ->whereBetween('status_laundry.waktu_status', [$awalPeriode, $akhirPeriode])
            ->select(
                'status_laundry.status',
                'status_laundry.catatan_status',
                'status_laundry.waktu_status',
                'transaksi.no_nota',
                DB::raw("COALESCE(pelanggan.nama_pelanggan, 'Pelanggan dihapus') as nama_pelanggan")
            )
            ->orderByDesc('status_laundry.waktu_status')
            ->limit(5)
            ->get();

        $transaksiTanpaRiwayat = DB::table('transaksi')
            ->leftJoin('pelanggan', 'transaksi.pelanggan_id', '=', 'pelanggan.id')
            ->whereBetween('transaksi.created_at', [$awalPeriode, $akhirPeriode])
            ->orderByDesc('transaksi.created_at')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('status_laundry')
                    ->whereColumn('status_laundry.no_nota', 'transaksi.no_nota');
            })
            ->select(
                'transaksi.status_cucian as status',
                'transaksi.created_at as waktu_status',
                'transaksi.no_nota',
                DB::raw("COALESCE(pelanggan.nama_pelanggan, 'Pelanggan dihapus') as nama_pelanggan")
            )
            ->limit(5)
            ->get()
            ->each(fn ($item) => $item->is_creation_fallback = true);

        return $aktivitas
            ->concat($transaksiTanpaRiwayat)
            ->sortByDesc(fn ($item) => Carbon::parse($item->waktu_status)->timestamp)
            ->take(5)
            ->map(function ($item) {
                $status = LaundryProgress::normalizeStatus((string) $item->status);
                $item->label = ! empty($item->is_creation_fallback) || $status === 'antrean'
                    ? 'Data cucian baru ditambahkan'
                    : 'Status cucian diperbarui';
                $item->status_label = self::STATUS_LABELS[$status] ?? ucfirst(str_replace('_', ' ', $status));
                $item->warna = self::STATUS_COLORS[$status] ?? '#4b91ed';

                return $item;
            })
            ->values();
    }
}
