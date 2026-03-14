<?php

namespace SciPHP;

class Differentiate
{
    public static function derivative(callable $f, float $x, float $h = 1e-6): float
    {
        return ($f($x + $h) - $f($x - $h)) / (2 * $h);
    }
}
