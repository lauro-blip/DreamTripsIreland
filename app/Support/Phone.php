<?php

namespace App\Support;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;

class Phone
{
    /** Normalise to E.164 (+15551234567). Returns null when the number is not valid. */
    public static function toE164(?string $raw, ?string $region): ?string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return null;
        }
        $region = strtoupper((string) $region);
        if ($region === '' || $region === 'ZZ') {
            $region = str_starts_with($raw, '+') ? 'ZZ' : 'US';
        }
        $util = PhoneNumberUtil::getInstance();
        try {
            $number = $util->parse($raw, $region === 'ZZ' ? null : $region);
        } catch (NumberParseException) {
            return null;
        }
        if (! $util->isPossibleNumber($number)) {
            return null;
        }

        return $util->format($number, PhoneNumberFormat::E164);
    }
}
