<?php

namespace Tests\Unit;

use App\Support\OperationalHours;
use App\Support\WhatsAppContact;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class UnitTest2Test extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_assert_true_laundry_berstatus_buka_tepat_pada_jam_buka(): void
    {
        $this->assertTrue($this->operationalHoursAt('07:00')['todayStatus'] === 'Buka');
    }

    public function test_assert_greater_than_jam_tutup_lebih_akhir_daripada_jam_buka(): void
    {
        $result = $this->operationalHoursAt('08:00');

        $this->assertGreaterThan(
            strtotime($result['openingTime']),
            strtotime($result['closingTime'])
        );
    }

    public function test_assert_array_has_key_data_kontak_admin_memiliki_url_whatsapp(): void
    {
        $this->assertArrayHasKey('whatsappUrl', WhatsAppContact::forAdmin(null));
    }

    public function test_assert_is_numeric_digit_nomor_whatsapp_admin_hanya_berisi_angka(): void
    {
        $result = WhatsAppContact::forAdmin(null);
        $digits = preg_replace('/\D+/', '', $result['whatsappDisplay']) ?? '';

        $this->assertIsNumeric($digits);
    }

    public function test_assert_is_string_url_pesan_whatsapp_berupa_string(): void
    {
        $this->assertIsString(WhatsAppContact::forAdmin(null)['customerWhatsappUrl']);
    }

    /**
     * @return array<string, string>
     */
    private function operationalHoursAt(string $time): array
    {
        Carbon::setTestNow(Carbon::parse('2026-11-29 '.$time, 'Asia/Makassar'));

        return OperationalHours::forSettings(null);
    }
}
