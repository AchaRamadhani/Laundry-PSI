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
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Adds an initial run of customer and laundry records for a local installation.
 * Invoice numbers follow the same GL-DDMMYY-### format as the transaction form.
 */
class InitialLaundryDataSeeder extends Seeder
{
    /** @var list<array{name: string, phone: string, transactions: list<array<string, mixed>>}> */
    private const CUSTOMERS = [
        [
            'name' => 'Acha',
            'phone' => '081242910340',
            'transactions' => [
                ['date' => '2026-10-30', 'service' => 'Cuci Lipat', 'qty' => 3.5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai', 'note' => 'Pisahkan pakaian putih.'],
                ['date' => '2026-11-03', 'service' => 'Cuci Setrika Lipat', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'qris'],
                ['date' => '2026-11-07', 'service' => 'Cuci Kering', 'qty' => 4.5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-11-12', 'service' => 'Pengering & Lipat', 'qty' => 3.2, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'qris'],
                ['date' => '2026-11-17', 'service' => 'Setrika', 'qty' => 2.5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-11-22', 'service' => 'Baju Bayi', 'qty' => 3, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'qris'],
                ['date' => '2026-11-27', 'service' => 'Satuan', 'qty' => 4, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-12-02', 'service' => 'Express', 'qty' => 3, 'status' => 'diproses', 'payment' => 'lunas', 'method' => 'qris'],
                ['date' => '2026-12-06', 'service' => 'Cuci Lipat', 'qty' => 3.5, 'status' => 'antrean', 'payment' => 'belum_lunas', 'method' => null],
            ],
        ],
        [
            'name' => 'Hasyim',
            'phone' => '081935293067',
            'transactions' => [
                ['date' => '2026-11-02', 'service' => 'Satuan', 'qty' => 2, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-11-18', 'service' => 'Treatment', 'qty' => 2, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
                ['date' => '2026-11-30', 'service' => 'Cuci Kering', 'qty' => 5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-12-04', 'service' => 'Pengering & Lipat', 'qty' => 3, 'status' => 'antrean', 'payment' => 'belum_lunas', 'method' => null],
            ],
        ],
        [
            'name' => 'Indah',
            'phone' => '0882020450198',
            'transactions' => [
                ['date' => '2026-11-05', 'service' => 'Cuci Setrika Lipat', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-11-22', 'service' => 'Cuci Lipat', 'qty' => 4, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'qris'],
                ['date' => '2026-12-01', 'service' => 'Satuan', 'qty' => 1, 'status' => 'dicuci', 'payment' => 'belum_lunas', 'method' => null],
            ],
        ],
        [
            'name' => 'Nabila Putri',
            'phone' => '081397642815',
            'transactions' => [
                ['date' => '2026-11-09', 'service' => 'Express', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-12-05', 'service' => 'Cuci Kering', 'qty' => 4, 'status' => 'antrean', 'payment' => 'belum_lunas', 'method' => null],
            ],
        ],
        [
            'name' => 'Dimas Pratama',
            'phone' => '082196475302',
            'transactions' => [
                ['date' => '2026-10-29', 'service' => 'Setrika', 'qty' => 2.5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'qris'],
                ['date' => '2026-11-15', 'service' => 'Pengering & Lipat', 'qty' => 4, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-12-03', 'service' => 'Treatment', 'qty' => 3, 'status' => 'diproses', 'payment' => 'belum_lunas', 'method' => null],
            ],
        ],
        [
            'name' => 'Rani Amelia',
            'phone' => '085241368907',
            'transactions' => [
                ['date' => '2026-11-10', 'service' => 'Baju Bayi', 'qty' => 3.5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-12-01', 'service' => 'Cuci Setrika Lipat', 'qty' => 3, 'status' => 'antrean', 'payment' => 'lunas', 'method' => 'qris'],
            ],
        ],
        [
            'name' => 'Fajar Hidayat',
            'phone' => '081286731954',
            'transactions' => [
                ['date' => '2026-11-18', 'service' => 'Satuan', 'qty' => 5, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
            ],
        ],
        [
            'name' => 'Siti Rahma',
            'phone' => '082174039256',
            'transactions' => [
                ['date' => '2026-11-02', 'service' => 'Cuci Kering', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-11-21', 'service' => 'Cuci Lipat', 'qty' => 5, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'qris'],
            ],
        ],
        [
            'name' => 'Budi Santoso',
            'phone' => '087861943205',
            'transactions' => [
                ['date' => '2026-10-28', 'service' => 'Express', 'qty' => 3, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
            ],
        ],
        [
            'name' => 'Citra Lestari',
            'phone' => '081339508172',
            'transactions' => [
                ['date' => '2026-11-03', 'service' => 'Treatment', 'qty' => 2, 'status' => 'selesai', 'payment' => 'lunas', 'method' => 'tunai', 'note' => 'Penanganan khusus untuk noda membandel.'],
                ['date' => '2026-11-25', 'service' => 'Setrika', 'qty' => 3, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
                ['date' => '2026-12-06', 'service' => 'Cuci Kering', 'qty' => 3, 'status' => 'diproses', 'payment' => 'lunas', 'method' => 'qris'],
            ],
        ],
        [
            'name' => 'Riko Saputra',
            'phone' => '085298471360',
            'transactions' => [
                ['date' => '2026-12-02', 'service' => 'Cuci Setrika Lipat', 'qty' => 3, 'status' => 'dicuci', 'payment' => 'lunas', 'method' => 'qris'],
            ],
        ],
        [
            'name' => 'Dewi Anggraini',
            'phone' => '082258491763',
            'transactions' => [
                ['date' => '2026-11-12', 'service' => 'Cuci Lipat', 'qty' => 4, 'status' => 'diambil', 'payment' => 'lunas', 'method' => 'tunai'],
                ['date' => '2026-11-27', 'service' => 'Pengering & Lipat', 'qty' => 3, 'status' => 'selesai', 'payment' => 'belum_lunas', 'method' => null],
            ],
        ],
        [
            'name' => 'Tono Wijaya',
            'phone' => '081275934621',
            'transactions' => [
                ['date' => '2026-12-04', 'service' => 'Satuan', 'qty' => 2, 'status' => 'antrean', 'payment' => 'lunas', 'method' => 'qris'],
            ],
        ],
        ['name' => 'Nadia Permata', 'phone' => '088137426590', 'transactions' => []],
        ['name' => 'Laila Azzahra', 'phone' => '085235091874', 'transactions' => []],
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
            throw new RuntimeException('Buat akun admin terlebih dahulu sebelum menjalankan InitialLaundryDataSeeder.');
        }

        $packages = PaketLaundry::query()
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->get()
            ->keyBy('nama_paket');

        $customersWithTransactions = collect(self::CUSTOMERS)
            ->flatMap(fn (array $customer) => $customer['transactions'])
            ->pluck('service')
            ->unique()
            ->filter(fn (string $service) => ! $packages->has($service));

        if ($customersWithTransactions->isNotEmpty()) {
            throw new RuntimeException(
                'Paket aktif belum tersedia: '.$customersWithTransactions->implode(', ').'. Aktifkan atau tambahkan paket laundry terlebih dahulu.'
            );
        }

        DB::transaction(function () use ($adminId, $packages): void {
            $customers = [];
            foreach (self::CUSTOMERS as $customerData) {
                $customers[$customerData['phone']] = Pelanggan::query()->updateOrCreate(
                    ['no_telp' => $customerData['phone']],
                    ['nama_pelanggan' => $customerData['name']],
                );
            }

            $records = [];
            foreach (self::CUSTOMERS as $customerData) {
                foreach ($customerData['transactions'] as $transaction) {
                    $records[] = [
                        ...$transaction,
                        'customer_name' => $customerData['name'],
                        'customer_phone' => $customerData['phone'],
                    ];
                }
            }

            usort($records, static fn (array $left, array $right): int => [$left['date'], $left['customer_name']] <=> [$right['date'], $right['customer_name']]
            );

            $dailySequence = [];
            foreach ($records as $record) {
                $enteredAt = Carbon::parse($record['date'], config('app.timezone'));
                $dateKey = $enteredAt->format('Y-m-d');
                $dailySequence[$dateKey] = ($dailySequence[$dateKey] ?? 0) + 1;
                $invoice = 'GL-'.$enteredAt->format('dmy').'-'.str_pad((string) $dailySequence[$dateKey], 3, '0', STR_PAD_LEFT);
                $package = $packages->get($record['service']);
                $this->saveTransaction($record, $invoice, $customers[$record['customer_phone']], $package, (int) $adminId);
            }
        });
    }

    /** @param array<string, mixed> $record */
    private function saveTransaction(array $record, string $invoice, Pelanggan $customer, PaketLaundry $package, int $adminId): void
    {
        $status = (string) $record['status'];
        $stages = self::SERVICE_STAGES[$package->nama_paket];
        $targetIndex = array_search($status, $stages, true);

        if ($targetIndex === false) {
            throw new RuntimeException("Status {$status} tidak sesuai dengan layanan {$package->nama_paket}.");
        }

        $isToday = (string) $record['date'] === Carbon::today(config('app.timezone'))->toDateString();
        $maxProgressMinutes = $isToday
            ? $targetIndex * 30
            : self::STAGE_HOURS[$status] * 60;
        $enteredAt = $this->entryTimeFor((string) $record['date'], $invoice, $maxProgressMinutes);

        $createdAt = $enteredAt;

        $quantity = (float) $record['qty'];
        $total = LaundryOptions::subtotalForPackage(
            $package->nama_paket,
            $package->kategori,
            $quantity,
            (float) $package->harga_mulai,
        );
        $paymentMethod = $record['payment'] === 'lunas' ? $record['method'] : null;
        if ($record['payment'] === 'lunas' && ! in_array($paymentMethod, ['tunai', 'qris'], true)) {
            throw new RuntimeException("Metode pembayaran untuk {$invoice} belum valid.");
        }

        $transaction = Transaksi::query()->updateOrCreate(
            ['no_nota' => $invoice],
            [
                'pelanggan_id' => $customer->id,
                'id_admin' => $adminId,
                'tanggal_masuk' => $enteredAt->toDateString(),
                'estimasi_selesai' => $enteredAt->copy()->addDays(max(1, (int) $package->durasi))->startOfDay(),
                'total_harga' => $total,
                'status_cucian' => $status,
                'status_pembayaran' => $record['payment'],
                'metode_pembayaran' => $paymentMethod,
                'completion_whatsapp_sent_at' => null,
                'catatan' => $record['note'] ?? null,
            ],
        );
        $transaction->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ])->save();

        DetailTransaksi::query()->updateOrCreate(
            ['no_nota' => $invoice, 'paket_laundry_id' => $package->id],
            ['berat_qty' => $quantity, 'subtotal' => $total],
        );

        foreach (array_slice($stages, 0, $targetIndex + 1) as $stageIndex => $stage) {
            if ($isToday) {
                $stageAt = $this->outsideLunchBreak($enteredAt->copy()->addMinutes($stageIndex * 30));
            } else {
                $stageAt = $this->outsideLunchBreak($enteredAt->copy()->addHours(self::STAGE_HOURS[$stage]));
            }

            StatusLaundry::query()->updateOrCreate(
                ['no_nota' => $invoice, 'status' => $stage],
                [
                    'id_admin' => $adminId,
                    'catatan_status' => self::STATUS_NOTES[$stage],
                    'waktu_status' => $stageAt,
                ],
            );
        }
    }

    private function entryTimeFor(string $date, string $invoice, int $progressMinutes = 0): Carbon
    {
        $timezone = (string) config('app.timezone');
        $now = Carbon::now($timezone);
        $currentMinute = ((int) $now->format('G') * 60) + (int) $now->format('i');
        $availableMinutes = 780;

        if ($date === $now->toDateString()) {
            $latestStartMinute = $currentMinute - $progressMinutes - ($progressMinutes > 0 ? 60 : 0);
            $availableMinutes = match (true) {
                $latestStartMinute < 720 => max(1, $latestStartMinute - 420 + 1),
                $latestStartMinute < 780 => 300,
                default => min(780, 300 + ($latestStartMinute - 780) + 1),
            };
        }

        $offset = hexdec(substr(hash('sha256', $date.'|'.$invoice), 0, 8)) % $availableMinutes;
        $minuteOfDay = $offset < 300 ? 420 + $offset : 780 + ($offset - 300);

        return Carbon::parse($date, $timezone)->setTime(intdiv($minuteOfDay, 60), $minuteOfDay % 60);
    }

    private function outsideLunchBreak(Carbon $time): Carbon
    {
        if ($time->format('H:i') >= '12:00' && $time->format('H:i') < '13:00') {
            return $time->setTime(13, 15);
        }

        return $time;
    }
}
