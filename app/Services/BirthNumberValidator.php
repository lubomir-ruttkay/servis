<?php

namespace App\Services;

class BirthNumberValidator
{
    public static function isValid(string $number): bool
    {
        $clean = preg_replace('/\s+/', '', $number) ?? '';
        if ($clean === '' || !ctype_digit($clean)) {
            return false;
        }

        $len = strlen($clean);
        if ($len !== 9 && $len !== 10) {
            return false;
        }

        if ($len === 10 && bcmod($clean, '11') !== '0') {
            return false;
        }

        $yearTwo = (int) substr($clean, 0, 2);
        $monthRaw = (int) substr($clean, 2, 2);
        $day = (int) substr($clean, 4, 2);

        if ($len === 9) {
            $year = 1900 + $yearTwo;
        } else {
            $year = $yearTwo < 54 ? 2000 + $yearTwo : 1900 + $yearTwo;
        }

        $month = $monthRaw > 50 ? $monthRaw - 50 : $monthRaw;

        if ($year < 1900 || $month < 1 || $month > 12 || $day < 1 || $day > 31) {
            return false;
        }

        return checkdate($month, $day, $year);
    }
}