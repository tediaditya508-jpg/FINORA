<?php

namespace App\Support;

class Currency
{
    /**
     * Format a numeric value as Indonesian Rupiah.
     */
    public static function format(float|int|string|null $amount, bool $withSymbol = true, int $decimals = 0): string
    {
        $formatted = number_format((float) ($amount ?? 0), $decimals, ',', '.');

        return $withSymbol ? 'Rp '.$formatted : $formatted;
    }

    /**
     * Format a value into a shorter, dashboard-friendly representation.
     */
    public static function compact(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);
        $absolute = abs($value);

        return match (true) {
            $absolute >= 1_000_000_000_000 => 'Rp '.number_format($value / 1_000_000_000_000, 1, ',', '.').' T',
            $absolute >= 1_000_000_000 => 'Rp '.number_format($value / 1_000_000_000, 1, ',', '.').' M',
            $absolute >= 1_000_000 => 'Rp '.number_format($value / 1_000_000, 1, ',', '.').' jt',
            $absolute >= 1_000 => 'Rp '.number_format($value / 1_000, 0, ',', '.').' rb',
            default => self::format($value),
        };
    }
}
