<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\PaketLaundry;
use App\Models\Pelanggan;
use App\Models\StatusLaundry;
use App\Models\Transaksi;
use App\Models\User;
use App\Support\LaundryOptions;
use App\Support\LaundryProgress;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Adds repeatable, varied local transactions across October, November, and December.
 * Run explicitly with: php artisan db:seed --class=AdditionalDashboardTransactionsSeeder
 */
class AdditionalDashboardTransactionsSeeder extends Seeder
{
    /** @var list<array<string, mixed>> */
    private const RECORDS = [
        ['invoice' => 'GL-021226-003', 'phone' => '082196475302', 'date' => '2026-12-02', 'service' => 'Express', 'qty' => 3, 'status' => 'diambil', 'estimate' => '2026-12-04', 'payment' => 'lunas', 'method' => 'tunai'],
        ['invoice' => 'GL-031226-002', 'phone' => '085241368907', 'date' => '2026-12-03', 'service' => 'Baju Bayi', 'qty' => 3.5, 'status' => 'diambil', 'estimate' => '2026-12-05', 'payment' => 'lunas', 'method' => 'qris'],
        ['invoice' => 'GL-031226-003', 'phone' => '081339508172', 'date' => '2026-12-03', 'service' => 'Treatment', 'qty' => 2.5, 'status' => 'dicuci', 'estimate' => '2026-12-05', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-041226-003', 'phone' => '087861943205', 'date' => '2026-12-04', 'service' => 'Setrika', 'qty' => 2.5, 'status' => 'selesai', 'estimate' => '2026-12-06', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-041226-004', 'phone' => '081275934621', 'date' => '2026-12-04', 'service' => 'Satuan', 'qty' => 4, 'status' => 'antrean', 'estimate' => '2026-12-06', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-041226-005', 'phone' => '082258491763', 'date' => '2026-12-04', 'service' => 'Cuci Setrika Lipat', 'qty' => 3.5, 'status' => 'disetrika', 'estimate' => '2026-12-06', 'payment' => 'lunas', 'method' => 'tunai'],
        ['invoice' => 'GL-051226-002', 'phone' => '081397642815', 'date' => '2026-12-05', 'service' => 'Pengering & Lipat', 'qty' => 4, 'status' => 'dikeringkan', 'estimate' => '2026-12-07', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-061226-003', 'phone' => '085298471360', 'date' => '2026-12-06', 'service' => 'Cuci Lipat', 'qty' => 3.5, 'status' => 'diproses', 'estimate' => '2026-12-08', 'payment' => 'lunas', 'method' => 'qris'],
        [
            'invoice' => 'GL-061226-004', 'phone' => '082174039256', 'date' => '2026-12-06',
            'service' => 'Cuci Kering', 'qty' => 3, 'status' => 'selesai', 'estimate' => '2026-12-06',
            'payment' => 'lunas', 'method' => 'tunai',
            'same_day_timeline' => true,
        ],
        ['invoice' => 'GL-051026-001', 'phone' => '081242910340', 'date' => '2026-10-05', 'service' => 'Setrika', 'qty' => 2.5, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'tunai'],
        ['invoice' => 'GL-101026-001', 'phone' => '081935293067', 'date' => '2026-10-10', 'service' => 'Cuci Kering', 'qty' => 4, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'qris'],
        ['invoice' => 'GL-151026-001', 'phone' => '0882020450198', 'date' => '2026-10-15', 'service' => 'Baju Bayi', 'qty' => 3, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-201026-001', 'phone' => '081339508172', 'date' => '2026-10-20', 'service' => 'Cuci Setrika Lipat', 'qty' => 3.5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
        ['invoice' => 'GL-251026-001', 'phone' => '082174039256', 'date' => '2026-10-25', 'service' => 'Pengering & Lipat', 'qty' => 4, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-061126-001', 'phone' => '081242910340', 'date' => '2026-11-06', 'service' => 'Express', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'qris'],
        ['invoice' => 'GL-081126-001', 'phone' => '081935293067', 'date' => '2026-11-08', 'service' => 'Treatment', 'qty' => 2.5, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-131126-001', 'phone' => '0882020450198', 'date' => '2026-11-13', 'service' => 'Cuci Lipat', 'qty' => 4, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
        ['invoice' => 'GL-201126-001', 'phone' => '085241368907', 'date' => '2026-11-20', 'service' => 'Satuan', 'qty' => 5, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'qris'],
        ['invoice' => 'GL-241126-001', 'phone' => '087861943205', 'date' => '2026-11-24', 'service' => 'Cuci Kering', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
        ['invoice' => 'GL-291126-001', 'phone' => '082258491763', 'date' => '2026-11-29', 'service' => 'Cuci Setrika Lipat', 'qty' => 4, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
        ['invoice' => 'GL-051226-003', 'phone' => '085235091874', 'date' => '2026-12-05', 'service' => 'Cuci Setrika Lipat', 'qty' => 3, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null, 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-005', 'phone' => '088137426590', 'date' => '2026-12-06', 'service' => 'Cuci Lipat', 'qty' => 3.5, 'status' => 'antrean', 'payment' => 'belum_lunas', 'method' => null, 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-006', 'phone' => '085235091874', 'date' => '2026-12-06', 'service' => 'Satuan', 'qty' => 2, 'status' => 'diproses', 'payment' => 'lunas', 'method' => 'tunai', 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-007', 'phone' => '081397642815', 'date' => '2026-12-06', 'service' => 'Setrika', 'qty' => 3, 'status' => 'disetrika', 'payment' => 'lunas', 'method' => 'qris', 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-008', 'phone' => '087861943205', 'date' => '2026-12-06', 'service' => 'Cuci Kering', 'qty' => 4, 'status' => 'dikeringkan', 'payment' => 'belum_lunas', 'method' => null, 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-009', 'phone' => '081339508172', 'date' => '2026-12-06', 'service' => 'Treatment', 'qty' => 3, 'status' => 'dicuci', 'payment' => 'lunas', 'method' => 'qris', 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-010', 'phone' => '081242910340', 'date' => '2026-12-06', 'service' => 'Baju Bayi', 'qty' => 2.5, 'status' => 'antrean', 'payment' => 'belum_lunas', 'method' => null, 'same_day_timeline' => true],
        ['invoice' => 'GL-061226-011', 'phone' => '081935293067', 'date' => '2026-12-06', 'service' => 'Express', 'qty' => 3, 'status' => 'diproses', 'payment' => 'lunas', 'method' => 'qris', 'same_day_timeline' => true],
    ];

    private const SERVICE_STAGES = [
        'Cuci Kering' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'selesai', 'diambil'],
        'Cuci Lipat' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'selesai', 'diambil'],
        'Cuci Setrika Lipat' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'disetrika', 'selesai', 'diambil'],
        'Setrika' => ['antrean', 'diproses', 'disetrika', 'selesai', 'diambil'],
        'Pengering & Lipat' => ['antrean', 'diproses', 'dikeringkan', 'selesai', 'diambil'],
        'Baju Bayi' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'selesai', 'diambil'],
        'Satuan' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'disetrika', 'selesai', 'diambil'],
        'Express' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'disetrika', 'selesai', 'diambil'],
        'Treatment' => ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'disetrika', 'selesai', 'diambil'],
    ];

    private const STAGE_HOURS = [
        'antrean' => 0,
        'diproses' => 2,
        'dicuci' => 7,
        'dikeringkan' => 24,
        'disetrika' => 36,
        'selesai' => 48,
        'diambil' => 72,
    ];

    private const STATUS_NOTES = [
        'antrean' => 'Pesanan diterima dan masuk antrean.',
        'diproses' => 'Cucian mulai diproses.',
        'dicuci' => 'Cucian sedang dicuci.',
        'dikeringkan' => 'Cucian sedang dikeringkan.',
        'disetrika' => 'Cucian sedang disetrika.',
        'selesai' => 'Cucian selesai diproses dan siap diambil.',
        'diambil' => 'Cucian telah diserahkan kepada pelanggan.',
    ];

    public function run(): void
    {
        $adminId = User::query()->value('id');
        if (! $adminId) {
            throw new RuntimeException('Buat akun admin terlebih dahulu sebelum menambahkan transaksi dashboard.');
        }

        $packages = PaketLaundry::query()
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->get()
            ->keyBy('nama_paket');

        DB::transaction(function () use ($adminId, $packages): void {
            foreach (self::RECORDS as $record) {
                $stages = self::SERVICE_STAGES[$record['service']];
                $targetIndex = array_search($record['status'], $stages, true);
                if ($targetIndex === false) {
                    throw new RuntimeException("Status {$record['status']} tidak sesuai dengan layanan {$record['service']}.");
                }

                $sameDayTimeline = isset($record['same_day_timeline']);
                $progressMinutes = $sameDayTimeline
                    ? $targetIndex * 45
                    : self::STAGE_HOURS[$record['status']] * 60;
                $enteredAt = $this->entryTimeFor(
                    (string) $record['date'],
                    (string) $record['invoice'],
                    $progressMinutes,
                    $sameDayTimeline,
                );
                $existingTransaction = Transaksi::query()->whereKey($record['invoice'])->first();
                if ($existingTransaction) {
                    if ($existingTransaction->created_at?->format('H:i:s') === '08:00:00') {
                        $existingTransaction->forceFill([
                            'created_at' => $enteredAt,
                            'updated_at' => $existingTransaction->updated_at?->copy(),
                        ])->saveQuietly();

                        $lastStatusAt = null;
                        foreach (array_slice($stages, 0, $targetIndex + 1) as $stageIndex => $stage) {
                            $statusAt = $this->seededStatusTime(
                                $stage,
                                $stageIndex,
                                $enteredAt,
                                $sameDayTimeline,
                                $lastStatusAt,
                            );
                            $existingTransaction->statusLaundry()
                                ->where('status', $stage)
                                ->update(['waktu_status' => $statusAt]);
                            $lastStatusAt = $statusAt;
                        }
                    }

                    if ($existingTransaction->created_at) {
                        $existingTransaction->statusLaundry()
                            ->where('status', 'antrean')
                            ->update(['waktu_status' => $existingTransaction->created_at]);
                    }

                    continue;
                }

                $customer = Pelanggan::query()->where('no_telp', $record['phone'])->first();
                if (! $customer) {
                    throw new RuntimeException("Pelanggan {$record['phone']} tidak ditemukan.");
                }

                $package = $packages->get($record['service']);
                if (! $package) {
                    throw new RuntimeException("Paket aktif {$record['service']} tidak ditemukan.");
                }

                $quantity = (float) $record['qty'];
                $total = LaundryOptions::subtotalForPackage(
                    $package->nama_paket,
                    $package->kategori,
                    $quantity,
                    (float) $package->harga_mulai,
                );
                $method = $record['payment'] === 'lunas' ? $record['method'] : null;

                if ($record['payment'] === 'lunas' && ! in_array($method, ['tunai', 'qris'], true)) {
                    throw new RuntimeException("Metode pembayaran untuk {$record['invoice']} tidak valid.");
                }

                $estimate = isset($record['estimate'])
                    ? Carbon::parse($record['estimate'], config('app.timezone'))->startOfDay()
                    : $enteredAt->copy()->addDays(max(1, (int) $package->durasi))->startOfDay();

                $transaction = Transaksi::query()->create([
                    'no_nota' => $record['invoice'],
                    'pelanggan_id' => $customer->id,
                    'id_admin' => $adminId,
                    'tanggal_masuk' => $record['date'],
                    'estimasi_selesai' => $estimate,
                    'total_harga' => $total,
                    'status_cucian' => $record['status'],
                    'status_pembayaran' => $record['payment'],
                    'metode_pembayaran' => $method,
                    'completion_whatsapp_sent_at' => null,
                    'catatan' => null,
                ]);
                $transaction->forceFill(['created_at' => $enteredAt, 'updated_at' => $enteredAt])->save();

                DetailTransaksi::query()->create([
                    'no_nota' => $transaction->no_nota,
                    'paket_laundry_id' => $package->id,
                    'berat_qty' => $quantity,
                    'subtotal' => $total,
                ]);

                $lastStatusAt = null;
                foreach (array_slice($stages, 0, $targetIndex + 1) as $stageIndex => $stage) {
                    $statusAt = $this->seededStatusTime(
                        $stage,
                        $stageIndex,
                        $enteredAt,
                        $sameDayTimeline,
                        $lastStatusAt,
                    );

                    StatusLaundry::query()->create([
                        'no_nota' => $transaction->no_nota,
                        'id_admin' => $adminId,
                        'status' => $stage,
                        'catatan_status' => self::STATUS_NOTES[$stage],
                        'waktu_status' => $statusAt,
                    ]);
                    $lastStatusAt = $statusAt;
                }
            }

            $this->completeHistoricalTransactions((int) $adminId);
        });
    }

    private function completeHistoricalTransactions(int $adminId): void
    {
        $transactions = Transaksi::query()
            ->with(['detailTransaksi.paketLaundry', 'statusLaundry'])
            ->whereBetween('tanggal_masuk', ['2026-10-01', '2026-11-30'])
            ->get();

        foreach ($transactions as $transaction) {
            $currentStatus = LaundryProgress::normalizeStatus((string) $transaction->status_cucian);
            if (in_array($currentStatus, ['selesai', 'diambil'], true)) {
                continue;
            }

            $targetStatus = in_array($currentStatus, ['antrean', 'diproses'], true)
                ? 'diambil'
                : 'selesai';
            $requiredStages = LaundryProgress::requiredStages($transaction);
            $targetIndex = array_search($targetStatus, $requiredStages, true);
            if ($targetIndex === false) {
                throw new RuntimeException("Tahapan {$targetStatus} tidak tersedia untuk nota {$transaction->no_nota}.");
            }

            $enteredAt = $transaction->created_at?->copy()
                ?? $this->entryTimeFor((string) $transaction->tanggal_masuk, (string) $transaction->no_nota);
            foreach (array_slice($requiredStages, 0, $targetIndex + 1) as $stage) {
                if ($transaction->statusLaundry->contains(fn (StatusLaundry $status) => $status->status === $stage)) {
                    continue;
                }

                StatusLaundry::query()->create([
                    'no_nota' => $transaction->no_nota,
                    'id_admin' => $adminId,
                    'status' => $stage,
                    'catatan_status' => self::STATUS_NOTES[$stage],
                    'waktu_status' => $stage === 'antrean'
                        ? $enteredAt
                        : $this->outsideLunchBreak(Carbon::instance($enteredAt->copy()->addHours(self::STAGE_HOURS[$stage]))),
                ]);
            }

            $updates = ['status_cucian' => $targetStatus];
            if ($targetStatus === 'diambil' && $transaction->status_pembayaran !== 'lunas') {
                $updates['status_pembayaran'] = 'lunas';
                $updates['metode_pembayaran'] = 'tunai';
            }

            $transaction->forceFill($updates)->save();
        }
    }

    private function entryTimeFor(
        string $date,
        string $invoice,
        int $progressMinutes = 0,
        bool $sameDayTimeline = false,
    ): Carbon {
        $timezone = (string) config('app.timezone');
        $now = Carbon::now($timezone);
        $currentMinute = ((int) $now->format('G') * 60) + (int) $now->format('i');
        $availableMinutes = 780;
        $latestStartMinute = 1259 - $progressMinutes - ($progressMinutes > 0 ? 60 : 0);

        if ($date === $now->toDateString() || $sameDayTimeline) {
            $latestAllowedMinute = $sameDayTimeline ? $latestStartMinute : 1259;
            if ($date === $now->toDateString()) {
                $latestAllowedMinute = min($latestAllowedMinute, $currentMinute - $progressMinutes - ($progressMinutes > 0 ? 60 : 0));
            }

            $availableMinutes = match (true) {
                $latestAllowedMinute < 720 => max(1, $latestAllowedMinute - 420 + 1),
                $latestAllowedMinute < 780 => 300,
                default => min(780, 300 + ($latestAllowedMinute - 780) + 1),
            };
        }

        $offset = hexdec(substr(hash('sha256', $date.'|'.$invoice), 0, 8)) % $availableMinutes;
        $minuteOfDay = $offset < 300 ? 420 + $offset : 780 + ($offset - 300);

        return Carbon::parse($date, $timezone)->setTime(intdiv($minuteOfDay, 60), $minuteOfDay % 60);
    }

    private function seededStatusTime(
        string $stage,
        int $stageIndex,
        Carbon $enteredAt,
        bool $sameDayTimeline,
        ?Carbon $previousStatusAt,
    ): Carbon {
        if ($stage === 'antrean') {
            return $enteredAt->copy();
        }

        $statusAt = $sameDayTimeline
            ? $enteredAt->copy()->addMinutes($stageIndex * 45)
            : $enteredAt->copy()->addHours(self::STAGE_HOURS[$stage]);

        if ($previousStatusAt && ! $statusAt->greaterThan($previousStatusAt)) {
            $statusAt = $previousStatusAt->copy()->addMinutes(15);
        }

        return $this->outsideLunchBreak($statusAt);
    }

    private function outsideLunchBreak(Carbon $time): Carbon
    {
        if ($time->format('H:i') >= '12:00' && $time->format('H:i') < '13:00') {
            return $time->setTime(13, 15);
        }

        return $time;
    }
}
