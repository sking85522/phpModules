<?php

namespace NumPHP\Random;

use NumPHP\Core\NDArray;

class Binomial
{
    public static function binomial(int $n, float $p, ?array $size = null)
    {
        if ($size === null) {
            return self::sample($n, $p);
        }
        $data = self::generate($size, $n, $p);
        return new NDArray($data, 'int');
    }

    private static function generate(array $shape, int $n, float $p)
    {
        if (empty($shape)) {
            return self::sample($n, $p);
        }
        $dim = array_shift($shape);
        $out = [];
        for ($i = 0; $i < $dim; $i++) {
            $out[] = self::generate($shape, $n, $p);
        }
        return $out;
    }

    private static function sample(int $n, float $p): int
    {
        $count = 0;
        for ($i = 0; $i < $n; $i++) {
            $u = (float) mt_rand() / mt_getrandmax();
            if ($u < $p) $count++;
        }
        return $count;
    }
}
