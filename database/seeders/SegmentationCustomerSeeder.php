<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\PaketLaundry;
use App\Models\Pelanggan;
use App\Models\StatusLaundry;
use App\Models\Transaksi;
use App\Models\User;
use App\Support\LaundryOptions;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Adds 35 new customer records and their own order histories to bring the
 * current local dataset to 50 customers and populate each segmentation group.
 */
class SegmentationCustomerSeeder extends Seeder
{
    private const INACTIVE_CUSTOMERS = [
        ['Rudi Hartono', '081276540381'],
        ['Melati Permata', '085294173608'],
        ['Andi Kurnia', '082193748650'],
        ['Fitria Ningsih', '081386427905'],
        ['Bayu Ramadhan', '087812560934'],
        ['Diah Anggraini', '085136972480'],
        ['Wahyu Prakoso', '081297463815'],
        ['Rina Oktavia', '082247591360'],
        ['Aditya Firmansyah', '085234816790'],
        ['Eka Pertiwi', '081365928417'],
    ];

    private const POTENTIAL_CUSTOMERS = [
        ['Maya Putri', '082135620941'],
        ['Farhan Akbar', '085256741380'],
        ['Putri Maharani', '081328574906'],
        ['Yoga Prasetyo', '082247630518'],
        ['Cindy Oktaviani', '085174962830'],
        ['Arif Setiawan', '081395286417'],
        ['Tika Puspitasari', '082159473860'],
        ['Bagus Pranata', '085397126048'],
        ['Wulan Sari', '081274963581'],
        ['Eko Saputra', '082139657402'],
        ['Nina Kartika', '085268139475'],
        ['Doni Kurniawan', '081351749286'],
        ['Rizky Maulana', '082135620947'],
    ];

    private const LOYAL_CUSTOMERS = [
        ['Lukman Hakim', '081278340965'],
        ['Salsa Aprilia', '085209473681'],
        ['Rizal Firmansyah', '082187365409'],
        ['Tania Safitri', '081347920658'],
        ['Ilham Maulana', '085376149820'],
        ['Ayu Wulandari', '082158304796'],
        ['Fikri Ramadhan', '081283746510'],
        ['Desi Kurnia', '085248170693'],
        ['Reza Pahlevi', '082169453870'],
        ['Mira Amelia', '081356208749'],
        ['Rangga Saputra', '085297641038'],
        ['Novi Lestari', '082137095624'],
    ];

    private const SERVICES = [
        'Cuci Lipat',
        'Cuci Kering',
        'Cuci Setrika Lipat',
        'Setrika',
        'Pengering & Lipat',
        'Baju Bayi',
        'Satuan',
        'Express',
        'Treatment',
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

    /** @var array<string, int> */
    private array $nextInvoiceSequence = [];

    public function run(): void
    {
        $adminId = User::query()->value('id');
        if (! $adminId) {
            throw new RuntimeException('Buat akun admin terlebih dahulu sebelum menambahkan data pelanggan.');
        }

        $packages = PaketLaundry::query()
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->get()
            ->keyBy('nama_paket');
        $records = $this->customerRecords();
        $createdCustomers = 0;
        $createdTransactions = 0;

        DB::transaction(function () use ($adminId, $packages, $records, &$createdCustomers, &$createdTransactions): void {
            $remaining = max(0, 50 - Pelanggan::query()->count());

            foreach ($records as $customerIndex => $record) {
                if ($remaining === 0) {
                    break;
                }

                if (Pelanggan::query()->where('no_telp', $record['phone'])->exists()) {
                    continue;
                }

                $orders = $record['transactions'];
                $firstOrder = $orders[0];
                $registeredAt = $this->entryTime($firstOrder['date'], 'customer|'.$record['phone']);
                $customer = Pelanggan::query()->create([
                    'nama_pelanggan' => $record['name'],
                    'no_telp' => $record['phone'],
                ]);
                $customer->forceFill([
                    'created_at' => $registeredAt,
                    'updated_at' => $registeredAt,
                ])->saveQuietly();

                foreach ($orders as $orderIndex => $order) {
                    $createdTransactions += $this->createTransaction(
                        $customer,
                        $order,
                        $customerIndex + $orderIndex,
                        $adminId,
                        $packages,
                    );
                }

                $createdCustomers++;
                $remaining--;
            }
        });

        $this->command?->info("Pelanggan baru: {$createdCustomers}; transaksi baru: {$createdTransactions}; total pelanggan: ".Pelanggan::query()->count());
    }

    /** @return list<array{name: string, phone: string, transactions: list<array{date: string, service: string, qty: float, status: string}>}> */
    private function customerRecords(): array
    {
        $records = [];

        foreach (self::INACTIVE_CUSTOMERS as $index => [$name, $phone]) {
            $day = 1 + ($index % 6);
            $service = self::SERVICES[($index + 3) % count(self::SERVICES)];
            $records[] = [
                'name' => $name,
                'phone' => $phone,
                'transactions' => [[
                    'date' => sprintf('2026-10-%02d', $day),
                    'service' => $service,
                    'qty' => $this->quantityFor($service, $index),
                    'status' => $index % 3 === 0 ? 'selesai' : 'diambil',
                ]],
            ];
        }

        foreach (self::POTENTIAL_CUSTOMERS as $index => [$name, $phone]) {
            $latestDate = sprintf('2026-12-%02d', 1 + (($index * 5) % 6));
            $dates = match ($index % 4) {
                0 => [$latestDate],
                1 => [sprintf('2026-10-%02d', 12 + ($index % 14)), $latestDate],
                2 => [sprintf('2026-11-%02d', 6 + ($index % 18)), $latestDate],
                default => [sprintf('2026-10-%02d', 15 + ($index % 10)), sprintf('2026-11-%02d', 20 + ($index % 6)), $latestDate],
            };

            $transactions = [];
            foreach ($dates as $orderIndex => $date) {
                $service = self::SERVICES[($index + $orderIndex * 2) % count(self::SERVICES)];
                $isLatest = $orderIndex === array_key_last($dates);
                $transactions[] = [
                    'date' => $date,
                    'service' => $service,
                    'qty' => $this->quantityFor($service, $index + $orderIndex),
                    'status' => $isLatest && str_starts_with($date, '2026-12-')
                        ? $this->recentStatus($index, $service)
                        : ($index % 2 === 0 ? 'diambil' : 'selesai'),
                ];
            }

            $records[] = ['name' => $name, 'phone' => $phone, 'transactions' => $transactions];
        }

        foreach (self::LOYAL_CUSTOMERS as $index => [$name, $phone]) {
            $dates = [
                sprintf('2026-10-%02d', 8 + ($index % 10)),
                sprintf('2026-10-%02d', 22 + ($index % 9)),
                sprintf('2026-11-%02d', 1 + ($index % 5)),
                sprintf('2026-11-%02d', 8 + ($index % 7)),
                sprintf('2026-11-%02d', 17 + ($index % 10)),
                sprintf('2026-12-%02d', 1 + ($index % 6)),
            ];
            $transactions = [];

            foreach ($dates as $orderIndex => $date) {
                $service = self::SERVICES[($index + $orderIndex * 3) % count(self::SERVICES)];
                $transactions[] = [
                    'date' => $date,
                    'service' => $service,
                    'qty' => $this->quantityFor($service, $index + $orderIndex),
                    'status' => $orderIndex === 5
                        ? $this->recentStatus($index + 1, $service)
                        : ($orderIndex % 3 === 0 ? 'diambil' : 'selesai'),
                ];
            }

            $records[] = ['name' => $name, 'phone' => $phone, 'transactions' => $transactions];
        }

        return $records;
    }

    /** @param array{date: string, service: string, qty: float, status: string} $order
     * @param  EloquentCollection<string, PaketLaundry>  $packages
     */
    private function createTransaction(Pelanggan $customer, array $order, int $index, int $adminId, EloquentCollection $packages): int
    {
        $package = $packages->get($order['service']);
        if (! $package) {
            throw new RuntimeException("Paket aktif {$order['service']} tidak ditemukan.");
        }

        $stages = self::SERVICE_STAGES[$order['service']];
        $targetIndex = array_search($order['status'], $stages, true);
        if ($targetIndex === false) {
            throw new RuntimeException("Status {$order['status']} tidak tersedia untuk paket {$order['service']}.");
        }

        $date = $order['date'];
        $invoice = $this->nextInvoice($date);
        $progressMinutes = $targetIndex * 45;
        $enteredAt = $this->entryTime($date, $invoice, $progressMinutes);
        $quantity = $order['qty'];
        $total = LaundryOptions::subtotalForPackage(
            $package->nama_paket,
            $package->kategori,
            (float) $quantity,
            (float) $package->harga_mulai,
        );
        $isTaken = $order['status'] === 'diambil';
        $isPaid = $isTaken || ($order['status'] === 'selesai' && $index % 2 === 0) || $index % 4 === 0;
        $paymentMethod = $isPaid ? ($index % 2 === 0 ? 'tunai' : 'qris') : null;

        $transaction = Transaksi::query()->create([
            'no_nota' => $invoice,
            'pelanggan_id' => $customer->id,
            'id_admin' => $adminId,
            'tanggal_masuk' => $date,
            'estimasi_selesai' => Carbon::parse($date, config('app.timezone'))->addDays(max(1, (int) $package->durasi))->startOfDay(),
            'total_harga' => $total,
            'status_cucian' => $order['status'],
            'status_pembayaran' => $isPaid ? 'lunas' : 'belum_lunas',
            'metode_pembayaran' => $paymentMethod,
            'completion_whatsapp_sent_at' => null,
            'catatan' => null,
        ]);
        $transaction->forceFill([
            'created_at' => $enteredAt,
            'updated_at' => $enteredAt,
        ])->saveQuietly();

        DetailTransaksi::query()->create([
            'no_nota' => $invoice,
            'paket_laundry_id' => $package->id,
            'berat_qty' => $quantity,
            'subtotal' => $total,
        ]);

        $lastStatusAt = null;
        foreach (array_slice($stages, 0, $targetIndex + 1) as $stageIndex => $stage) {
            $statusAt = $this->statusTime($stage, $stageIndex, $enteredAt, $date === Carbon::today(config('app.timezone'))->toDateString());
            if ($lastStatusAt && ! $statusAt->greaterThan($lastStatusAt)) {
                $statusAt = $this->outsideLunchBreak($lastStatusAt->copy()->addMinutes(15));
            }

            StatusLaundry::query()->create([
                'no_nota' => $invoice,
                'id_admin' => $adminId,
                'status' => $stage,
                'catatan_status' => self::STATUS_NOTES[$stage],
                'waktu_status' => $statusAt,
            ]);
            $lastStatusAt = $statusAt;
        }

        return 1;
    }

    private function nextInvoice(string $date): string
    {
        if (! array_key_exists($date, $this->nextInvoiceSequence)) {
            $prefix = 'GL-'.Carbon::parse($date, config('app.timezone'))->format('dmy').'-';
            $latest = Transaksi::query()->where('no_nota', 'like', $prefix.'%')->orderByDesc('no_nota')->value('no_nota');
            $this->nextInvoiceSequence[$date] = $latest ? ((int) substr((string) $latest, -3)) + 1 : 1;
        }

        $prefix = 'GL-'.Carbon::parse($date, config('app.timezone'))->format('dmy').'-';
        do {
            $invoice = $prefix.str_pad((string) $this->nextInvoiceSequence[$date]++, 3, '0', STR_PAD_LEFT);
        } while (Transaksi::query()->whereKey($invoice)->exists());

        return $invoice;
    }

    private function entryTime(string $date, string $seed, int $progressMinutes = 0): Carbon
    {
        $timezone = (string) config('app.timezone');
        $now = Carbon::now($timezone);
        $latestMinute = 1259 - $progressMinutes - ($progressMinutes > 0 ? 60 : 0);
        if ($date === $now->toDateString()) {
            $currentMinute = ((int) $now->format('G') * 60) + (int) $now->format('i');
            $latestMinute = min($latestMinute, $currentMinute - $progressMinutes - ($progressMinutes > 0 ? 60 : 0));
        }

        $availableMinutes = match (true) {
            $latestMinute < 720 => max(1, $latestMinute - 420 + 1),
            $latestMinute < 780 => 300,
            default => min(780, 300 + ($latestMinute - 780) + 1),
        };
        $offset = hexdec(substr(hash('sha256', $date.'|'.$seed), 0, 8)) % $availableMinutes;
        $minuteOfDay = $offset < 300 ? 420 + $offset : 780 + ($offset - 300);

        return Carbon::parse($date, $timezone)->setTime(intdiv($minuteOfDay, 60), $minuteOfDay % 60);
    }

    private function statusTime(string $stage, int $stageIndex, Carbon $enteredAt, bool $sameDay): Carbon
    {
        $statusAt = $sameDay
            ? $enteredAt->copy()->addMinutes($stageIndex * 45)
            : $enteredAt->copy()->addHours(self::STAGE_HOURS[$stage]);

        return $this->outsideLunchBreak($statusAt);
    }

    private function outsideLunchBreak(Carbon $time): Carbon
    {
        if ($time->format('H:i') >= '12:00' && $time->format('H:i') < '13:00') {
            return $time->setTime(13, 15);
        }

        return $time;
    }

    private function recentStatus(int $index, string $service): string
    {
        $desired = ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'disetrika', 'selesai', 'diambil'][$index % 7];
        if (in_array($desired, self::SERVICE_STAGES[$service], true)) {
            return $desired;
        }

        return match ($desired) {
            'dicuci' => 'diproses',
            'dikeringkan' => in_array('dicuci', self::SERVICE_STAGES[$service], true) ? 'dicuci' : 'diproses',
            default => 'diproses',
        };
    }

    private function quantityFor(string $service, int $index): float
    {
        if ($service === 'Satuan') {
            return (float) (2 + ($index % 5));
        }

        return 3.0 + (($index % 5) * 0.5);
    }
}
