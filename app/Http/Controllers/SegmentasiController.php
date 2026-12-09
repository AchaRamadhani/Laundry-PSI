<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Support\WhatsAppLink;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SegmentasiController extends Controller
{
    private const ANALYSIS_PERIOD_DAYS = 90;

    private const LOYAL_MIN_SCORE = 4;

    private const POTENTIAL_MIN_RECENCY_SCORE = 3;

    private const POTENTIAL_MIN_TOTAL_SCORE = 9;

    public function index(Request $request): View
    {
        $today = Carbon::today();
        $periodStart = $today->copy()->subDays(self::ANALYSIS_PERIOD_DAYS - 1)->toDateString();
        $periodEnd = $today->toDateString();

        // R uses the latest transaction date; F and M use the same rolling 90-day window.
        $customers = Pelanggan::query()
            ->withCount(['transaksi as frequency_90_days' => function (Builder $query) use ($periodStart, $periodEnd) {
                $query->whereBetween('tanggal_masuk', [$periodStart, $periodEnd]);
            }])
            ->withSum(['transaksi as monetary_90_days' => function (Builder $query) use ($periodStart, $periodEnd) {
                $query->whereBetween('tanggal_masuk', [$periodStart, $periodEnd]);
            }], 'total_harga')
            ->withMax('transaksi as transaksi_terakhir', 'tanggal_masuk')
            ->get();

        $customers->each(function (Pelanggan $customer) use ($today): void {
            $lastTransaction = $customer->getAttribute('transaksi_terakhir');
            $lastTransactionDate = $lastTransaction ? Carbon::parse($lastTransaction)->startOfDay() : null;
            $recencyDays = $lastTransactionDate
                ? ($lastTransactionDate->greaterThan($today) ? 0 : (int) $lastTransactionDate->diffInDays($today))
                : 999999;

            $customer->setAttribute('recency_days', $recencyDays);
            $customer->setAttribute('frequency_90_days', (int) $customer->getAttribute('frequency_90_days'));
            $customer->setAttribute('monetary_90_days', (float) ($customer->getAttribute('monetary_90_days') ?? 0));
        });

        // Score each RFM dimension from 1 to 5 by quintile. Equal values keep the same score.
        $recencyScores = $this->scoreDimension($customers, 'recency_days', higherIsBetter: false);
        $frequencyScores = $this->scoreDimension($customers, 'frequency_90_days', higherIsBetter: true);
        $monetaryScores = $this->scoreDimension($customers, 'monetary_90_days', higherIsBetter: true);

        $customers->each(function (Pelanggan $customer) use ($recencyScores, $frequencyScores, $monetaryScores): void {
            $id = $customer->getKey();
            $recencyScore = $recencyScores[$id] ?? 1;
            $frequencyScore = $frequencyScores[$id] ?? 1;
            $monetaryScore = $monetaryScores[$id] ?? 1;
            $totalScore = $recencyScore + $frequencyScore + $monetaryScore;

            if (
                $recencyScore >= self::LOYAL_MIN_SCORE
                && $frequencyScore >= self::LOYAL_MIN_SCORE
                && $monetaryScore >= self::LOYAL_MIN_SCORE
            ) {
                $segmentKey = 'loyal';
                $segmentLabel = 'Loyal';
            } elseif (
                $recencyScore >= self::POTENTIAL_MIN_RECENCY_SCORE
                && $totalScore >= self::POTENTIAL_MIN_TOTAL_SCORE
            ) {
                $segmentKey = 'potensial';
                $segmentLabel = 'Potensial';
            } else {
                $segmentKey = 'kurang-aktif';
                $segmentLabel = 'Kurang Aktif';
            }

            $customer->setAttribute('rfm_recency_score', $recencyScore);
            $customer->setAttribute('rfm_frequency_score', $frequencyScore);
            $customer->setAttribute('rfm_monetary_score', $monetaryScore);
            $customer->setAttribute('rfm_total_score', $totalScore);
            $customer->setAttribute('rfm_score_label', sprintf('R%d · F%d · M%d', $recencyScore, $frequencyScore, $monetaryScore));
            $customer->setAttribute('segment_key', $segmentKey);
            $customer->setAttribute('segment_label', $segmentLabel);
            $customer->setAttribute(
                'whatsapp_url',
                WhatsAppLink::forPhone(
                    $customer->no_telp,
                    $this->pesanPromo($customer->nama_pelanggan, $segmentKey)
                )
            );
        });

        $jumlahPelanggan = $customers->count();
        $pelangganLoyal = $customers->where('segment_key', 'loyal')->count();
        $pelangganPotensial = $customers->where('segment_key', 'potensial')->count();
        $pelangganKurangAktif = $customers->where('segment_key', 'kurang-aktif')->count();

        $search = trim((string) $request->query('search', ''));
        $segmen = strtolower(trim((string) $request->query('segmen', '')));
        if (! in_array($segmen, ['', 'loyal', 'potensial', 'kurang-aktif'], true)) {
            $segmen = '';
        }

        $searchTerm = mb_strtolower($search);
        $filteredCustomers = $customers
            ->filter(function (Pelanggan $customer) use ($searchTerm, $segmen): bool {
                $matchesSearch = $searchTerm === ''
                    || mb_stripos((string) $customer->nama_pelanggan, $searchTerm) !== false
                    || mb_stripos((string) $customer->no_telp, $searchTerm) !== false;

                return $matchesSearch
                    && ($segmen === '' || $customer->getAttribute('segment_key') === $segmen);
            })
            ->sort(function (Pelanggan $left, Pelanggan $right): int {
                $dateComparison = strcmp(
                    (string) $right->getAttribute('transaksi_terakhir'),
                    (string) $left->getAttribute('transaksi_terakhir')
                );

                return $dateComparison !== 0
                    ? $dateComparison
                    : strcasecmp((string) $left->nama_pelanggan, (string) $right->nama_pelanggan);
            })
            ->values();

        $perPage = 10;
        $lastPage = max(1, (int) ceil($filteredCustomers->count() / $perPage));
        $currentPage = min(LengthAwarePaginator::resolveCurrentPage(), $lastPage);
        $pelanggan = new LengthAwarePaginator(
            $filteredCustomers->forPage($currentPage, $perPage)->values(),
            $filteredCustomers->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
        $pelanggan->withQueryString();

        return view('segmentasi.index', compact(
            'pelanggan',
            'jumlahPelanggan',
            'pelangganLoyal',
            'pelangganPotensial',
            'pelangganKurangAktif',
            'search',
            'segmen'
        ));
    }

    /**
     * Score a dimension using population quintiles, preserving ties.
     *
     * @param  Collection<int, Pelanggan>  $customers
     * @return array<int|string, int>
     */
    private function scoreDimension(Collection $customers, string $attribute, bool $higherIsBetter): array
    {
        $total = $customers->count();
        if ($total === 0) {
            return [];
        }

        $groups = $customers
            ->groupBy(fn (Pelanggan $customer): string => (string) (float) $customer->getAttribute($attribute))
            ->sortKeys(SORT_NUMERIC);

        // Worst-to-best order: high days are worse for Recency; low values are worse for F and M.
        if (! $higherIsBetter) {
            $groups = $groups->reverse();
        }

        $scores = [];
        $position = 0;

        foreach ($groups as $group) {
            $groupSize = $group->count();
            $percentile = ($position + ($groupSize / 2)) / $total;
            $score = max(1, min(5, (int) ceil($percentile * 5)));

            foreach ($group as $customer) {
                $scores[$customer->getKey()] = $score;
            }

            $position += $groupSize;
        }

        return $scores;
    }

    private function pesanPromo(string $nama, string $segmen): string
    {
        $sapaan = "Halo, Kak {$nama}!";
        $namaLaundry = "G'Laundry";

        return match ($segmen) {
            'loyal' => "{$sapaan} Terima kasih sudah menjadi pelanggan setia {$namaLaundry}. Sebagai apresiasi, gunakan kode promo [KODE_PROMO] untuk transaksi berikutnya. Tunjukkan kode ini kepada admin saat bertransaksi.",
            'potensial' => "{$sapaan} Kami ingin memberikan promo untuk kunjunganmu berikutnya ke {$namaLaundry}. Gunakan kode promo [KODE_PROMO] saat bertransaksi. Kami tunggu kedatanganmu!",
            default => "{$sapaan} Sudah lama kami tidak menyapa! Kami ingin mengundangmu kembali ke {$namaLaundry} dengan kode promo [KODE_PROMO] untuk transaksi berikutnya. Tunjukkan kode ini kepada admin saat bertransaksi.",
        };
    }
}
