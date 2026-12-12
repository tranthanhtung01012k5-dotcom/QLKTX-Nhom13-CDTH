<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class Fmt
{
    public static function vnd(float|int|string|null $value): string
    {
        return number_format((float) $value, 0, ',', '.').' ₫';
    }

    public static function date(CarbonInterface|string|null $value, string $format = 'd/m/Y'): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return ($value instanceof CarbonInterface ? $value : Carbon::parse($value))->format($format);
    }

    public static function datetime(CarbonInterface|string|null $value): string
    {
        return self::date($value, 'd/m/Y H:i');
    }

    public static function initials(?string $name): string
    {
        $parts = preg_split('/\s+/u', trim((string) $name)) ?: [];
        $last = end($parts) ?: '';

        return mb_strtoupper(mb_substr($last, 0, 1)) ?: '?';
    }
}
