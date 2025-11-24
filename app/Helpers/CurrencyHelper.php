<?php

namespace App\Helpers;

class CurrencyHelper
{
    public static function formatCurrency(float $amount, string $currency = 'IDR'): string
    {
        if ($currency === 'IDR') {
            return 'Rp ' . number_format($amount, 0, ',', '.');
        }

        return number_format($amount, 2, ',', '.');
    }

    public static function parseCurrency(string $currencyString): float
    {
        $value = preg_replace('/[^0-9.,]/', '', $currencyString);
        $value = str_replace('.', '', $value);
        $value = str_replace(',', '.', $value);

        return (float) $value;
    }

    public static function calculateTreesFromDonation(float $amount, float $costPerTree = 50000): int
    {
        return (int) ceil($amount / $costPerTree);
    }

    public static function calculateCO2Saved(int $treeCount): float
    {
        return $treeCount * 20;
    }

    public static function calculateAreaGreened(int $treeCount): float
    {
        return $treeCount * 10;
    }
}
