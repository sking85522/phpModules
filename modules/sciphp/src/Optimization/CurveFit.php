<?php

namespace SciPHP\Optimization;

class CurveFit
{
    public static function curve_fit(callable $f, array $xdata, array $ydata, array $p0 = null, int $max_iter = 200, float $lr = 0.01, float $tol = 1e-6): array
    {
        $m = count($xdata);
        if ($m === 0) return ['params' => [], 'cov' => null, 'success' => false];
        if ($p0 === null) $p0 = [1.0];
        $p = $p0;
        $n = count($p);
        $prev = self::loss($f, $xdata, $ydata, $p);
        for ($iter = 0; $iter < $max_iter; $iter++) {
            $grad = array_fill(0, $n, 0.0);
            $eps = 1e-6;
            for ($i = 0; $i < $n; $i++) {
                $p1 = $p; $p1[$i] += $eps;
                $p2 = $p; $p2[$i] -= $eps;
                $l1 = self::loss($f, $xdata, $ydata, $p1);
                $l2 = self::loss($f, $xdata, $ydata, $p2);
                $grad[$i] = ($l1 - $l2) / (2 * $eps);
            }
            for ($i = 0; $i < $n; $i++) {
                $p[$i] -= $lr * $grad[$i];
            }
            $cur = self::loss($f, $xdata, $ydata, $p);
            if (abs($prev - $cur) < $tol) break;
            $prev = $cur;
        }
        return ['params' => $p, 'cov' => null, 'success' => true];
    }

    private static function loss(callable $f, array $xdata, array $ydata, array $p): float
    {
        $sum = 0.0;
        $n = count($xdata);
        for ($i = 0; $i < $n; $i++) {
            $yhat = $f($xdata[$i], $p);
            $r = $yhat - $ydata[$i];
            $sum += $r * $r;
        }
        return $sum;
    }
}
