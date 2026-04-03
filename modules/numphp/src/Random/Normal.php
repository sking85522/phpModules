<?php

namespace NumPHP\Random;

use NumPHP\Core\NDArray;

class Normal
{
    public static function normal(float $loc = 0.0, float $scale = 1.0, ?array $size = null)
    {
        if ($size === null) {
            $z = self::boxMuller();
            return $loc + $scale * $z;
        }
        $data = self::generate($size, $loc, $scale);
        return new NDArray($data, 'float');
    }

    private static function generate(array $shape, float $loc, float $scale)
    {
        if (empty($shape)) {
            return $loc + $scale * self::boxMuller();
        }
        $dim = array_shift($shape);
        $result = [];
        for ($i = 0; $i < $dim; $i++) {
            $result[] = self::generate($shape, $loc, $scale);
        }
        return $result;
    }

    private static function boxMuller(): float
    {
        $u1 = 0.0;
        $u2 = 0.0;
        while ($u1 === 0.0) $u1 = (float) mt_rand() / mt_getrandmax();
        while ($u2 === 0.0) $u2 = (float) mt_rand() / mt_getrandmax();
        return sqrt(-2.0 * log($u1)) * cos(2.0 * M_PI * $u2);
    }
}
