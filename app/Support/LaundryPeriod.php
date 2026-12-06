<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Http\Request;

final class LaundryPeriod
{
    /** @return array{0: int, 1: int, 2: Carbon, 3: Carbon, 4: array<int, string>} */
    public static function resolve(Request $request): array
    {
        $today = now();
        $input = (string) $request->query('periode', '');

        if (preg_match('/^(\d{4})-(\d{2})$/', $input, $matches)) {
            $tahun = (int) $matches[1];
            $bulan = (int) $matches[2];
        } else {
            $bulan = (int) $request->query('bulan', $today->month);
            $tahun = (int) $request->query('tahun', $today->year);
        }

        if ($bulan < 1 || $bulan > 12) {
            $bulan = $today->month;
        }

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = $today->year;
        }

        $awalBulan = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $akhirBulan = $awalBulan->copy()->endOfMonth();
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return [$bulan, $tahun, $awalBulan, $akhirBulan, $namaBulan];
    }
}
