<?php

namespace App\Support;

class Currency
{
    public const SUFFIX = 'ج.س';

    public static function format(float|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return number_format($value, 2).' '.self::SUFFIX;
    }

    public static function formatNumber(float|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return number_format($value, 2);
    }
}
