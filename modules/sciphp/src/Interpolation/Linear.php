<?php

namespace SciPHP\Interpolation;

class Linear
{
    public static function interp1d(array $x, array $y, float $xi): float
    {
        $n = count($x);
        if ($n === 0) return 0.0;
        if ($xi <= $x[0]) return $y[0];
        if ($xi >= $x[$n-1]) return $y[$n-1];
        for ($i = 0; $i < $n - 1; $i++) {
            if ($xi >= $x[$i] && $xi <= $x[$i+1]) {
                $t = ($xi - $x[$i]) / ($x[$i+1] - $x[$i]);
                return (1 - $t) * $y[$i] + $t * $y[$i+1];
            }
        }
        return $y[$n-1];
    }

    public static function interp1d_array(array $x, array $y, array $xi): array
    {
        $out = [];
        foreach ($xi as $v) $out[] = self::interp1d($x, $y, $v);
        return $out;
    }
}
