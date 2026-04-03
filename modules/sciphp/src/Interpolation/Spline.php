<?php

namespace SciPHP\Interpolation;

class Spline
{
    public static function splrep(array $x, array $y): array
    {
        return ['x' => $x, 'y' => $y];
    }

    public static function splev(array $tck, float $xi): float
    {
        return Linear::interp1d($tck['x'], $tck['y'], $xi);
    }

    public static function splint(array $tck, float $a, float $b, int $n = 100): float
    {
        $h = ($b - $a) / $n;
        $sum = 0.0;
        for ($i = 0; $i <= $n; $i++) {
            $x = $a + $i * $h;
            $sum += self::splev($tck, $x);
        }
        return $sum * $h;
    }

    public static function splder(array $tck): array
    {
        return $tck;
    }

    public static function splantider(array $tck): array
    {
        return $tck;
    }
}
