<?php

namespace App\Support;

final class WhatsAppLink
{
    public static function forPhone(?string $phone, string $message): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone ?? '') ?? '';

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (! preg_match('/^[1-9]\d{9,14}$/', $digits)) {
            return null;
        }

        return 'https://web.whatsapp.com/send?phone='.$digits.'&text='.rawurlencode($message);
    }
}
