<?php

namespace App\Support;

use Illuminate\Support\Str;

final class CountryFlags
{
    /** @var array<string, string> */
    private static array $codes = [];

    public static function emoji(?string $country = null, ?string $code = null): string
    {
        $resolved = self::code($country, $code);
        if ($resolved === null) {
            return '🌍';
        }

        return implode('', array_map(static fn (string $letter): string => mb_chr(127397 + ord($letter)), str_split($resolved)));
    }

    public static function code(?string $country = null, ?string $code = null): ?string
    {
        $normalizedCode = strtoupper(trim((string) $code));
        if (preg_match('/^[A-Z]{2}$/', $normalizedCode)) {
            return $normalizedCode;
        }
        if (blank($country)) {
            return null;
        }

        self::loadCodes();

        return self::$codes[self::normalize($country)] ?? null;
    }

    private static function loadCodes(): void
    {
        if (self::$codes !== []) {
            return;
        }
        foreach (range('A', 'Z') as $first) {
            foreach (range('A', 'Z') as $second) {
                $code = $first.$second;
                $name = \Locale::getDisplayRegion('und_'.$code, 'en');
                if ($name !== '' && $name !== $code) {
                    self::$codes[self::normalize($name)] = $code;
                }
            }
        }
        self::$codes['united kingdom'] = 'GB';
        self::$codes['united states'] = 'US';
        self::$codes['uk'] = 'GB';
        self::$codes['usa'] = 'US';
        self::$codes += [
            'antigua and barbuda' => 'AG',
            'bosnia and herzegovina' => 'BA',
            'cabo verde' => 'CV',
            'congo' => 'CG',
            'ivory coast' => 'CI',
            'myanmar' => 'MM',
            'palestine' => 'PS',
            'saint kitts and nevis' => 'KN',
            'saint lucia' => 'LC',
            'saint vincent and the grenadines' => 'VC',
            'sao tome and principe' => 'ST',
            'trinidad and tobago' => 'TT',
            'turkey' => 'TR',
        ];
    }

    private static function normalize(string $country): string
    {
        return Str::of($country)->lower()->ascii()->replaceMatches('/[^a-z0-9]+/', ' ')->trim()->toString();
    }
}
