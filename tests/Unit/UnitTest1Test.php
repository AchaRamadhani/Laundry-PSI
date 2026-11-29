<?php

namespace Tests\Unit;

use App\Models\DetailTransaksi;
use App\Models\PaketLaundry;
use App\Models\Transaksi;
use App\Support\LaundryOptions;
use App\Support\LaundryProgress;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Tests\TestCase;

class UnitTest1Test extends TestCase
{
    public function test_assert_is_array_filter_layanan_mengembalikan_array(): void
    {
        $this->assertIsArray(LaundryOptions::serviceNamesForFilter('cuci-kering'));
    }

    public function test_assert_not_empty_filter_layanan_cuci_kering_tidak_kosong(): void
    {
        $this->assertNotEmpty(LaundryOptions::serviceNamesForFilter('cuci-kering'));
    }

    public function test_assert_same_urutan_tahap_cuci_kering_sesuai_alur_laundry(): void
    {
        $this->assertSame(
            ['antrean', 'diproses', 'dicuci', 'dikeringkan', 'selesai', 'diambil'],
            LaundryProgress::requiredStages($this->transaksiWithService('Cuci Kering'))
        );
    }

    public function test_assert_count_cuci_kering_memiliki_enam_tahap_status(): void
    {
        $this->assertCount(
            6,
            LaundryProgress::requiredStages($this->transaksiWithService('Cuci Kering'))
        );
    }

    public function test_assert_contains_tahap_cuci_kering_memuat_status_dicuci(): void
    {
        $this->assertContains(
            'dicuci',
            LaundryProgress::requiredStages($this->transaksiWithService('Cuci Kering'))
        );
    }

    private function transaksiWithService(string $serviceName): Transaksi
    {
        $package = new PaketLaundry;
        $package->nama_paket = $serviceName;

        $detail = new DetailTransaksi;
        $detail->setRelation('paketLaundry', $package);

        $transaksi = new Transaksi;
        $transaksi->status_cucian = 'antrean';
        $transaksi->setRelation('detailTransaksi', new EloquentCollection([$detail]));
        $transaksi->setRelation('statusLaundry', new EloquentCollection);

        return $transaksi;
    }
}
