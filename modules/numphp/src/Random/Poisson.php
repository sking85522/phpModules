<?php

namespace NumPHP\Random;

use NumPHP\Core\NDArray;

class Poisson
{
    public static function poisson(float $lam = 1.0, ?array $size = null)
    {
        if ($size === null) {
            return self::sample($lam);
        }
        $data = self::generate($size, $lam);
        return new NDArray($data, 'int');
    }

    private static function generate(array $shape, float $lam)
    {
        if (empty($shape)) {
            return self::sample($lam);
        }
        $dim = array_shift($shape);
        $out = [];
        for ($i = 0; $i < $dim; $i++) {
            $out[] = self::generate($shape, $lam);
        }
        return $out;
    }

    private static function sample(float $lam): int
    {
        $L = exp(-$lam);
        $k = 0;
        $p = 1.0;
        do {
            $k++;
            $p *= (float) mt_rand() / mt_getrandmax();
        } while ($p > $L);
        return $k - 1;
    }
}
