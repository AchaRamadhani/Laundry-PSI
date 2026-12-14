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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Adds a consistent local operational data set for December 7–15, 2026.
 * Run explicitly with: php artisan db:seed --class=RecentDecemberTransactionsSeeder
 */
class RecentDecemberTransactionsSeeder extends Seeder
{
    /** @var array<string, int> Number of new notes for each date. */
    private const DAILY_ADDITIONS = [
        '2026-12-07' => 8,
        '2026-12-08' => 8,
        '2026-12-09' => 8,
        '2026-12-10' => 8,
        '2026-12-11' => 7,
        '2026-12-12' => 8,
        '2026-12-13' => 8,
        '2026-12-14' => 7,
        '2026-12-15' => 6,
    ];

    /** @var array<string, int> Existing notes already use sequence 001 on these dates. */
    private const STARTING_SEQUENCE = [
        '2026-12-11' => 2,
        '2026-12-15' => 2,
    ];

    /** @var array<string, list<string>> */
    private const TARGET_STATUSES = [
        '2026-12-07' => ['diambil', 'selesai', 'diambil', 'diambil', 'selesai', 'diambil', 'diambil', 'selesai'],
        '2026-12-08' => ['diambil', 'diambil', 'selesai', 'diambil', 'selesai', 'diambil', 'diambil', 'selesai'],
        '2026-12-09' => ['diambil', 'selesai', 'diambil', 'diambil', 'selesai', 'diambil', 'selesai', 'diambil'],
        '2026-12-10' => ['diambil', 'diambil', 'selesai', 'diambil', 'diambil', 'selesai', 'diambil', 'selesai'],
        '2026-12-11' => ['diambil', 'selesai', 'disetrika', 'diambil', 'selesai', 'diambil', 'diambil'],
        '2026-12-12' => ['diambil', 'selesai', 'dikeringkan', 'diambil', 'selesai', 'dikeringkan', 'diambil', 'selesai'],
        '2026-12-13' => ['selesai', 'dikeringkan', 'dicuci', 'selesai', 'dikeringkan', 'dicuci', 'dikeringkan', 'selesai'],
        '2026-12-14' => ['antrean', 'diproses', 'dicuci', 'diproses', 'antrean', 'dicuci', 'diproses'],
        '2026-12-15' => ['antrean', 'antrean', 'antrean', 'antrean', 'antrean', 'antrean'],
    ];

    /** @var array<string, array{nama: string, telepon: string}> */
    private const NEW_CUSTOMERS = [
        'dina' => ['nama' => 'Dina Permatasari', 'telepon' => '081298765431'],
        'ardi' => ['nama' => 'Ardiansyah Putra', 'telepon' => '082145678932'],
        'riska' => ['nama' => 'Riska Amalia', 'telepon' => '085172463980'],
        'fajar' => ['nama' => 'Fajar Ramadhan', 'telepon' => '087712345608'],
        'maya' => ['nama' => 'Maya Kurniasih', 'telepon' => '081357924680'],
        'nur' => ['nama' => 'Nur Aisyah', 'telepon' => '082378901456'],
        'tiara' => ['nama' => 'Tiara Maharani', 'telepon' => '085791246803'],
        'iqbal' => ['nama' => 'Iqbal Firmansyah', 'telepon' => '089512478630'],
    ];

    /** @var array<string, string> */
    private const NEW_CUSTOMER_BY_NOTE = [
        'GL-071226-001' => 'dina',
        'GL-081226-001' => 'ardi',
        'GL-081226-002' => 'riska',
        'GL-091226-001' => 'fajar',
        'GL-091226-002' => 'maya',
        'GL-101226-001' => 'nur',
        'GL-111226-002' => 'tiara',
        'GL-121226-001' => 'iqbal',
        'GL-131226-001' => 'dina',
        'GL-131226-002' => 'ardi',
        'GL-141226-001' => 'riska',
        'GL-151226-002' => 'fajar',
        'GL-151226-003' => 'maya',
    ];

    /** @var array<string, list<string>> Service-specific stages, matching LaundryProgress. */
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

    /** @var array<string, int> Business minutes spent moving into each next stage. */
    private const STAGE_MINUTES = [
        'antrean' => 0,
        'diproses' => 30,
        'dicuci' => 90,
        'dikeringkan' => 180,
        'disetrika' => 180,
        'selesai' => 360,
        'diambil' => 120,
    ];

    /** @var array<string, string> */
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
        $timezone = (string) config('app.timezone');
        $adminId = User::query()->orderBy('id')->value('id');
        if (! $adminId) {
            throw new RuntimeException('Akun admin diperlukan sebelum menambahkan data transaksi.');
        }

        $packages = PaketLaundry::query()
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->orderBy('id')
            ->get()
            ->keyBy('nama_paket');
        if ($packages->isEmpty()) {
            throw new RuntimeException('Tidak ada paket laundry aktif untuk transaksi baru.');
        }

        $existingCustomers = Pelanggan::query()->orderBy('id')->get();
        if ($existingCustomers->isEmpty()) {
            throw new RuntimeException('Tambahkan pelanggan sebelum membuat transaksi.');
        }

        $plans = $this->buildPlans($packages, $timezone);
        $existingNotes = Transaksi::query()
            ->whereIn('no_nota', array_column($plans, 'invoice'))
            ->pluck('no_nota')
            ->all();

        $added = DB::transaction(function () use ($plans, $existingNotes, $existingCustomers, $adminId, $timezone): int {
            $addedCount = 0;
            $oldCustomers = $existingCustomers->keyBy('id');
            $newCustomers = [];

            foreach ($plans as $plan) {
                if (in_array($plan['invoice'], $existingNotes, true)) {
                    continue;
                }

                $customerKey = self::NEW_CUSTOMER_BY_NOTE[$plan['invoice']] ?? null;
                if ($customerKey !== null) {
                    $customer = $newCustomers[$customerKey] ?? null;
                    if (! $customer) {
                        $customerData = self::NEW_CUSTOMERS[$customerKey];
                        $customer = Pelanggan::query()->where('no_telp', $customerData['telepon'])->first();
                        if ($customer && $customer->nama_pelanggan !== $customerData['nama']) {
                            throw new RuntimeException("Nomor pelanggan untuk {$customerData['nama']} sudah digunakan oleh orang lain.");
                        }
                        if (! $customer) {
                            $customer = Pelanggan::query()->create([
                                'nama_pelanggan' => $customerData['nama'],
                                'no_telp' => $customerData['telepon'],
                            ]);
                            $customer->forceFill([
                                'created_at' => $plan['entered_at'],
                                'updated_at' => $plan['entered_at'],
                            ])->saveQuietly();
                        }
                        $newCustomers[$customerKey] = $customer;
                    }
                } else {
                    $customerIndex = hexdec(substr(hash('sha256', $plan['invoice'].'|customer'), 0, 8)) % $oldCustomers->count();
                    $customer = $oldCustomers->values()->get($customerIndex);
                }

                $package = $plan['package'];
                $quantity = $plan['quantity'];
                $total = LaundryOptions::subtotalForPackage(
                    $package->nama_paket,
                    $package->kategori,
                    $quantity,
                    (float) $package->harga_mulai,
                );
                $paid = $plan['status'] === 'diambil'
                    || hexdec(substr(hash('sha256', $plan['invoice'].'|payment'), 0, 2)) % 4 === 0;
                $paymentMethod = $paid
                    ? (hexdec(substr(hash('sha256', $plan['invoice'].'|method'), 0, 2)) % 2 === 0 ? 'tunai' : 'qris')
                    : null;

                $estimate = Carbon::parse($plan['date'], $timezone)
                    ->startOfDay()
                    ->addDays(max(1, (int) $package->durasi));

                $transaction = Transaksi::query()->create([
                    'no_nota' => $plan['invoice'],
                    'pelanggan_id' => $customer->id,
                    'id_admin' => $adminId,
                    'tanggal_masuk' => $plan['date'],
                    'estimasi_selesai' => $estimate,
                    'total_harga' => $total,
                    'status_cucian' => $plan['status'],
                    'status_pembayaran' => $paid ? 'lunas' : 'belum_lunas',
                    'metode_pembayaran' => $paymentMethod,
                    'completion_whatsapp_sent_at' => null,
                    'catatan' => null,
                ]);
                $transaction->forceFill([
                    'created_at' => $plan['entered_at'],
                    'updated_at' => $plan['entered_at'],
                ])->saveQuietly();

                DetailTransaksi::query()->create([
                    'no_nota' => $transaction->no_nota,
                    'paket_laundry_id' => $package->id,
                    'berat_qty' => $quantity,
                    'subtotal' => $total,
                    'created_at' => $plan['entered_at'],
                    'updated_at' => $plan['entered_at'],
                ]);

                $path = self::SERVICE_STAGES[$package->nama_paket] ?? array_keys(LaundryProgress::STAGES);
                $targetIndex = array_search($plan['status'], $path, true);
                if ($targetIndex === false) {
                    throw new RuntimeException("Status {$plan['status']} tidak tersedia untuk layanan {$package->nama_paket}.");
                }

                $statusAt = $plan['entered_at']->copy();
                foreach (array_slice($path, 0, $targetIndex + 1) as $stage) {
                    if ($stage !== 'antrean') {
                        $statusAt = $this->addOperationalMinutes($statusAt, self::STAGE_MINUTES[$stage]);
                    }

                    StatusLaundry::query()->create([
                        'no_nota' => $transaction->no_nota,
                        'id_admin' => $adminId,
                        'status' => $stage,
                        'catatan_status' => self::STATUS_NOTES[$stage],
                        'waktu_status' => $statusAt,
                        'created_at' => $statusAt,
                        'updated_at' => $statusAt,
                    ]);
                }

                $addedCount++;
            }

            return $addedCount;
        });

        $this->command?->info("{$added} transaksi baru disimpan untuk 7–15 Desember 2026; harga dihitung dari tarif paket aktif.");
    }

    /**
     * @param  Collection<string, PaketLaundry>  $packages
     * @return list<array{invoice: string, date: string, status: string, package: PaketLaundry, quantity: float, entered_at: Carbon}>
     */
    private function buildPlans(Collection $packages, string $timezone): array
    {
        $plans = [];
        foreach (self::TARGET_STATUSES as $date => $statuses) {
            $count = self::DAILY_ADDITIONS[$date];
            $sequence = self::STARTING_SEQUENCE[$date] ?? 1;
            if (count($statuses) !== $count) {
                throw new RuntimeException("Jumlah status rencana tidak sesuai untuk tanggal {$date}.");
            }

            foreach ($statuses as $index => $status) {
                $invoice = 'GL-'.Carbon::parse($date, $timezone)->format('dmy').'-'.str_pad((string) ($sequence + $index), 3, '0', STR_PAD_LEFT);
                $eligiblePackages = $packages->filter(function (PaketLaundry $package) use ($status): bool {
                    $stages = self::SERVICE_STAGES[$package->nama_paket] ?? array_keys(LaundryProgress::STAGES);

                    return in_array($status, $stages, true);
                })->values();
                if ($eligiblePackages->isEmpty()) {
                    throw new RuntimeException("Tidak ada paket aktif yang mendukung status {$status}.");
                }

                $packageIndex = hexdec(substr(hash('sha256', $invoice.'|service'), 0, 8)) % $eligiblePackages->count();
                $package = $eligiblePackages->get($packageIndex);
                $quantity = $this->quantityFor($package, $invoice);

                $plans[] = [
                    'invoice' => $invoice,
                    'date' => $date,
                    'status' => $status,
                    'package' => $package,
                    'quantity' => $quantity,
                    'entered_at' => $this->entryTime($date, $invoice, $timezone),
                ];
            }
        }

        return $plans;
    }

    private function quantityFor(PaketLaundry $package, string $invoice): float
    {
        $choices = LaundryOptions::unitForPackage($package->nama_paket, $package->kategori) === 'kg'
            ? [3.0, 3.5, 4.0, 4.5, 5.0, 6.0]
            : [3.0, 4.0, 5.0, 6.0];
        $index = hexdec(substr(hash('sha256', $invoice.'|quantity'), 0, 8)) % count($choices);

        return $choices[$index];
    }

    private function entryTime(string $date, string $invoice, string $timezone): Carbon
    {
        $latestMinute = match ($date) {
            '2026-12-13', '2026-12-14' => 660, // Beri waktu agar tahap aktif selesai pada hari yang sama.
            '2026-12-15' => 719, // Data tanggal 15 dimulai setelah buka, sebelum istirahat.
            default => 1259,
        };

        $morningStart = 420;
        $morningEnd = min(720, $latestMinute + 1);
        $afternoonStart = 780;
        $afternoonEnd = min(1260, $latestMinute + 1);
        $morningMinutes = max(0, $morningEnd - $morningStart);
        $afternoonMinutes = max(0, $afternoonEnd - $afternoonStart);
        $availableMinutes = $morningMinutes + $afternoonMinutes;
        $offset = hexdec(substr(hash('sha256', $date.'|'.$invoice.'|time'), 0, 8)) % $availableMinutes;

        $minute = $offset < $morningMinutes
            ? $morningStart + $offset
            : $afternoonStart + ($offset - $morningMinutes);

        return Carbon::parse($date, $timezone)->setTime(intdiv($minute, 60), $minute % 60);
    }

    private function addOperationalMinutes(Carbon $time, int $minutes): Carbon
    {
        $result = $time->copy();
        while ($minutes > 0) {
            $minuteOfDay = ((int) $result->format('G') * 60) + (int) $result->format('i');

            if ($minuteOfDay < 420) {
                $result->setTime(7, 0);
                $minuteOfDay = 420;
            } elseif ($minuteOfDay >= 1260) {
                $result->addDay()->setTime(7, 0);
                $minuteOfDay = 420;
            } elseif ($minuteOfDay >= 720 && $minuteOfDay < 780) {
                $result->setTime(13, 0);
                $minuteOfDay = 780;
            }

            $nextBreakOrClose = $minuteOfDay < 720 ? 720 : 1260;
            $availableUntilBoundary = $nextBreakOrClose - $minuteOfDay;
            $advance = min($minutes, $availableUntilBoundary);
            $result->addMinutes($advance);
            $minutes -= $advance;

            if ($minutes > 0) {
                if ($nextBreakOrClose === 720) {
                    $result->setTime(13, 0);
                } else {
                    $result->addDay()->setTime(7, 0);
                }
            }
        }

        if ($result->format('H:i') === '12:00') {
            $result->setTime(13, 0);
        }

        return $result;
    }
}
