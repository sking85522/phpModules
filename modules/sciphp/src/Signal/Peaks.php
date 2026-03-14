<?php

namespace SciPHP\Signal;

class Peaks
{
    public static function find_peaks(array $x, float $height = null): array
    {
        $idx = [];
        $n = count($x);
        for ($i = 1; $i < $n - 1; $i++) {
            if ($x[$i] > $x[$i-1] && $x[$i] > $x[$i+1]) {
                if ($height === null || $x[$i] >= $height) $idx[] = $i;
            }
        }
        return $idx;
    }
}
