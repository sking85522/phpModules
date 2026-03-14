<?php

namespace SciPHP\Interpolation;

class Cubic
{
    public static function cubic_spline(array $x, array $y, float $xi): float
    {
        // placeholder (fallback to linear)
        return Linear::interp1d($x, $y, $xi);
    }
}
