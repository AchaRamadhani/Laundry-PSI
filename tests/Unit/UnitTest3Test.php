<?php

namespace Tests\Unit;

use App\Support\WhatsAppContact;
use Tests\TestCase;

class UnitTest3Test extends TestCase
{
    public function test_assert_string_starts_with_url_pesan_mengarah_ke_tautan_whatsapp(): void
    {
        $this->assertStringStartsWith(
            'https://wa.me/',
            WhatsAppContact::forAdmin(null)['customerWhatsappUrl']/* */
        );
    }

    public function test_assert_not_null_url_pesan_whatsapp_memiliki_host(): void
    {
        $url = WhatsAppContact::forAdmin(null)['customerWhatsappUrl'];

        $this->assertNotNull(parse_url($url, PHP_URL_HOST));
    }

    public function test_assert_matches_regular_expression_url_pesan_whatsapp_memiliki_format_nomor_dan_text(): void
    {
        $this->assertMatchesRegularExpression(
            '~^https://wa\\.me/\\d+\\?text=~',
            WhatsAppContact::forAdmin(null)['customerWhatsappUrl']
        );
    }

    public function test_assert_string_contains_string_pesan_whatsapp_memuat_penanda_nomor_nota(): void
    {
        $this->assertStringContainsString(
            '*No. Nota*',
            WhatsAppContact::customerMessage()
        );
    }

    public function test_assert_string_ends_with_pesan_whatsapp_diakhiri_ucapan_terima_kasih(): void
    {
        $this->assertStringEndsWith(
            'Terima kasih!*',
            WhatsAppContact::customerMessage()
        );
    }
}
