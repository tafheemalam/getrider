<?php

namespace App\Support;

class Phone
{
    /**
     * Normalise a Pakistani number to digits-only international format.
     * "0312 3333949" / "+92 312 3333949" / "923123333949" => "923123333949".
     */
    public static function toInternational(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if (str_starts_with($digits, '0092')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '92'.substr($digits, 1);
        } elseif (strlen($digits) === 10 && str_starts_with($digits, '3')) {
            $digits = '92'.$digits;
        }

        return $digits;
    }

    /** E.164 form for tel: links and structured data, e.g. "+923123333949". */
    public static function e164(?string $number): string
    {
        $digits = static::toInternational($number);

        return $digits === '' ? '' : '+'.$digits;
    }

    public static function whatsappLink(?string $number, ?string $message = null): string
    {
        $url = 'https://wa.me/'.static::toInternational($number);

        return filled($message) ? $url.'?text='.rawurlencode($message) : $url;
    }
}
