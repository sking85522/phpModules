<?php

namespace SciPHP;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;

class Differentiate
{
    public static function array_namespace(...$args)
    {
        $x = $args[0] ?? null;
        if ($x instanceof NDArray) return 'NumPHP';
        return 'PHP';
    }

    public static function derivative(callable $f, float $x, float $dx = 1e-6, int $n = 1): float
    {
        if ($n <= 0) return $f($x);
        $df = ($f($x + $dx) - $f($x - $dx)) / (2.0 * $dx);
        if ($n === 1) return $df;
        return self::derivative(fn($t) => ($f($t + $dx) - $f($t - $dx)) / (2.0 * $dx), $x, $dx, $n - 1);
    }

    public static function hessian(callable $f, array $x, float $dx = 1e-5): array
    {
        $n = count($x);
        $H = array_fill(0, $n, array_fill(0, $n, 0.0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $xpp = $x; $xpp[$i] += $dx; $xpp[$j] += $dx;
                $xpm = $x; $xpm[$i] += $dx; $xpm[$j] -= $dx;
                $xmp = $x; $xmp[$i] -= $dx; $xmp[$j] += $dx;
                $xmm = $x; $xmm[$i] -= $dx; $xmm[$j] -= $dx;
                $H[$i][$j] = ($f($xpp) - $f($xpm) - $f($xmp) + $f($xmm)) / (4.0 * $dx * $dx);
            }
        }
        return $H;
    }

    public static function jacobian(callable $f, array $x, float $dx = 1e-5): array
    {
        $fx = $f($x);
        $m = is_array($fx) ? count($fx) : 1;
        $n = count($x);
        $J = array_fill(0, $m, array_fill(0, $n, 0.0));
        for ($i = 0; $i < $n; $i++) {
            $xp = $x; $xp[$i] += $dx;
            $xm = $x; $xm[$i] -= $dx;
            $fp = $f($xp);
            $fm = $f($xm);
            if (!is_array($fp)) $fp = [$fp];
            if (!is_array($fm)) $fm = [$fm];
            for ($k = 0; $k < $m; $k++) {
                $J[$k][$i] = ($fp[$k] - $fm[$k]) / (2.0 * $dx);
            }
        }
        return $J;
    }

    public static function xp_capabilities(...$args)
    {
        return ['device' => 'cpu', 'dtype' => 'float64'];
    }

    public static function xp_copy(...$args)
    {
        $x = $args[0] ?? null;
        if ($x instanceof NDArray) return np::array($x->getData());
        if (is_array($x)) return array_map(fn($v) => is_array($v) ? $v : $v, $x);
        return $x;
    }

    public static function xp_promote(...$args)
    {
        return $args;
    }
}
