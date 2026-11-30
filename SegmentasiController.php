<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SegmentasiController extends Controller
{
    private const LOYAL_MIN_TRANSACTIONS = 6;

    private const LOYAL_RECENT_DAYS = 30;

    private const ACTIVE_WINDOW_DAYS = 60;

    private const FREQUENCY_WINDOW_DAYS = 90;

    public function index(Request $request): View
    {
        $hariIni = Carbon::today();
        $batas90Hari = $hariIni->copy()->subDays(self::FREQUENCY_WINDOW_DAYS)->toDateString();
        $batas60Hari = $hariIni->copy()->subDays(self::ACTIVE_WINDOW_DAYS)->toDateString();
        $batas30Hari = $hariIni->copy()->subDays(self::LOYAL_RECENT_DAYS)->toDateString();
        $akhirHariIni = $hariIni->toDateString();

        $jumlahPelanggan = Pelanggan::query()->count();
        $pelangganLoyal = $this->pelangganLoyalQuery($batas90Hari, $batas30Hari, $akhirHariIni)->count();
        $pelangganAktif60Hari = Pelanggan::query()->whereHas('transaksi', function (Builder $query) use ($batas60Hari, $akhirHariIni) {
            $query->whereBetween('tanggal_masuk', [$batas60Hari, $akhirHariIni]);
        })->count();
        $pelangganPotensial = max(0, $pelangganAktif60Hari - $pelangganLoyal);
        $pelangganKurangAktif = max(0, $jumlahPelanggan - $pelangganAktif60Hari);

        $query = Pelanggan::query()
            ->withCount('transaksi as jumlah_transaksi')
            ->withCount(['transaksi as transaksi_90_hari' => function (Builder $transactionQuery) use ($batas90Hari, $akhirHariIni) {
                $transactionQuery->whereBetween('tanggal_masuk', [$batas90Hari, $akhirHariIni]);
            }])
            ->withMax('transaksi as transaksi_terakhir', 'tanggal_masuk');

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('no_telp', 'like', "%{$search}%");
            });
        }

        $segmen = strtolower(trim((string) $request->query('segmen', '')));
        if (! in_array($segmen, ['', 'loyal', 'potensial', 'kurang-aktif'], true)) {
            $segmen = '';
        }
        if ($segmen === 'loyal') {
            $query->whereHas('transaksi', function (Builder $transactionQuery) use ($batas90Hari, $akhirHariIni) {
                $transactionQuery->whereBetween('tanggal_masuk', [$batas90Hari, $akhirHariIni]);
            }, '>=', self::LOYAL_MIN_TRANSACTIONS)
                ->whereHas('transaksi', function (Builder $transactionQuery) use ($batas30Hari, $akhirHariIni) {
                    $transactionQuery->whereBetween('tanggal_masuk', [$batas30Hari, $akhirHariIni]);
                });
        } elseif ($segmen === 'potensial') {
            $query->whereHas('transaksi', function (Builder $transactionQuery) use ($batas60Hari, $akhirHariIni) {
                $transactionQuery->whereBetween('tanggal_masuk', [$batas60Hari, $akhirHariIni]);
            })->where(function (Builder $builder) use ($batas90Hari, $batas30Hari, $akhirHariIni) {
                $builder->whereHas('transaksi', function (Builder $transactionQuery) use ($batas90Hari, $akhirHariIni) {
                    $transactionQuery->whereBetween('tanggal_masuk', [$batas90Hari, $akhirHariIni]);
                }, '<', self::LOYAL_MIN_TRANSACTIONS)
                    ->orWhereDoesntHave('transaksi', function (Builder $transactionQuery) use ($batas30Hari, $akhirHariIni) {
                        $transactionQuery->whereBetween('tanggal_masuk', [$batas30Hari, $akhirHariIni]);
                    });
            });
        } elseif ($segmen === 'kurang-aktif') {
            $query->whereDoesntHave('transaksi', function (Builder $transactionQuery) use ($batas60Hari, $akhirHariIni) {
                $transactionQuery->whereBetween('tanggal_masuk', [$batas60Hari, $akhirHariIni]);
            });
        }

        $pelanggan = $query->orderByDesc('transaksi_terakhir')
            ->orderBy('nama_pelanggan')
            ->paginate(10)
            ->withQueryString();

        $pelanggan->getCollection()->transform(function (Pelanggan $item) use ($batas30Hari, $batas60Hari) {
            $transaksiTerakhir = $item->getAttribute('transaksi_terakhir');
            $transaksi90Hari = (int) $item->getAttribute('transaksi_90_hari');

            $terakhir = $transaksiTerakhir
                ? Carbon::parse($transaksiTerakhir)->toDateString()
                : null;

            if ($transaksi90Hari >= self::LOYAL_MIN_TRANSACTIONS && $terakhir && $terakhir >= $batas30Hari) {
                $item->setAttribute('segment_key', 'loyal');
                $item->setAttribute('segment_label', 'Loyal');
            } elseif ($terakhir && $terakhir >= $batas60Hari) {
                $item->setAttribute('segment_key', 'potensial');
                $item->setAttribute('segment_label', 'Potensial');
            } else {
                $item->setAttribute('segment_key', 'kurang-aktif');
                $item->setAttribute('segment_label', 'Kurang Aktif');
            }

            $item->setAttribute(
                'lama_menjadi_pelanggan',
                $this->lamaMenjadiPelanggan($item->created_at)
            );
            $item->setAttribute(
                'whatsapp_url',
                $this->whatsappPromoUrl($item, (string) $item->getAttribute('segment_key'))
            );

            return $item;
        });

        return view('segmentasi.index', compact(
            'pelanggan', 'jumlahPelanggan', 'pelangganLoyal', 'pelangganPotensial',
            'pelangganKurangAktif', 'search', 'segmen'
        ));
    }

    /**
     * @return Builder<Pelanggan>
     */
    private function pelangganLoyalQuery(string $batas90Hari, string $batas30Hari, string $akhirHariIni): Builder
    {
        return Pelanggan::query()
            ->whereHas('transaksi', function (Builder $query) use ($batas90Hari, $akhirHariIni) {
                $query->whereBetween('tanggal_masuk', [$batas90Hari, $akhirHariIni]);
            }, '>=', self::LOYAL_MIN_TRANSACTIONS)
            ->whereHas('transaksi', function (Builder $query) use ($batas30Hari, $akhirHariIni) {
                $query->whereBetween('tanggal_masuk', [$batas30Hari, $akhirHariIni]);
            });
    }

    private function lamaMenjadiPelanggan(?CarbonInterface $tanggalDaftar): string
    {
        if (! $tanggalDaftar) {
            return '—';
        }

        $selisih = $tanggalDaftar->diff(Carbon::now());
        if ($selisih->y > 0) {
            return $selisih->y.' tahun '.$selisih->m.' bulan';
        }
        if ($selisih->m > 0) {
            return $selisih->m.' bulan';
        }

        return 'Kurang dari 1 bulan';
    }

    private function whatsappPromoUrl(Pelanggan $pelanggan, string $segmentKey): ?string
    {
        $nama = trim((string) $pelanggan->nama_pelanggan) ?: 'Kak';

        $pesan = match ($segmentKey) {
            'loyal' => "Halo, Kak {$nama}! Terima kasih sudah menjadi pelanggan setia G'Laundry. Sebagai apresiasi, kami ingin memberikan reward khusus untuk Anda. Balas pesan ini untuk mengetahui promo reward yang tersedia. 😊",
            'potensial' => "Halo, Kak {$nama}! Terima kasih sudah menggunakan layanan G'Laundry. Kami siap membantu kebutuhan laundry Anda berikutnya. Balas pesan ini untuk mengetahui layanan dan promo yang sedang tersedia. 😊",
            'kurang-aktif' => "Halo, Kak {$nama}! Sudah lama kami tidak bertemu di G'Laundry. Yuk, datang kembali! Balas pesan ini untuk menanyakan promo khusus pelanggan yang kembali. Kami tunggu kedatangannya. 😊",
            default => null,
        };

        if ($pesan === null) {
            return null;
        }

        $nomor = preg_replace('/\D+/', '', (string) $pelanggan->no_telp) ?? '';
        if ($nomor === '') {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62'.$nomor;
        }

        if (strlen($nomor) < 10 || strlen($nomor) > 15) {
            return null;
        }

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }
}
