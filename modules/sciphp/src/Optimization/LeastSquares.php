<?php

namespace SciPHP\Optimization;

class LeastSquares
{
    public static function least_squares(callable $fun, array $x0, int $max_iter = 100, float $lr = 0.01, float $tol = 1e-6): array
    {
        $p = $x0;
        $n = count($p);
        $prev = self::loss($fun, $p);
        $eps = 1e-6;
        for ($iter = 0; $iter < $max_iter; $iter++) {
            $grad = array_fill(0, $n, 0.0);
            $r0 = $fun($p);
            for ($i = 0; $i < $n; $i++) {
                $p1 = $p; $p1[$i] += $eps;
                $r1 = $fun($p1);
                $g = 0.0;
                $m = count($r0);
                for ($k = 0; $k < $m; $k++) {
                    $g += 2 * $r0[$k] * (($r1[$k] - $r0[$k]) / $eps);
                }
                $grad[$i] = $g;
            }
            for ($i = 0; $i < $n; $i++) {
                $p[$i] -= $lr * $grad[$i];
            }
            $cur = self::loss($fun, $p);
            if (abs($prev - $cur) < $tol) break;
            $prev = $cur;
        }
        return ['x' => $p, 'cost' => $prev, 'success' => true];
    }

    private static function loss(callable $fun, array $p): float
    {
        $r = $fun($p);
        $sum = 0.0;
        foreach ($r as $v) {
            $sum += $v * $v;
        }
        return $sum;
    }
}
