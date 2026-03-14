<?php

namespace SciPHP\Optimization;

class Root
{
    public static function root(callable $f, float $x0, int $max_iter = 50, float $tol = 1e-8): array
    {
        $x = $x0;
        $eps = 1e-6;
        for ($i = 0; $i < $max_iter; $i++) {
            $fx = $f($x);
            $df = ($f($x + $eps) - $f($x - $eps)) / (2 * $eps);
            if ($df == 0.0) break;
            $xnew = $x - $fx / $df;
            if (abs($xnew - $x) < $tol) { $x = $xnew; break; }
            $x = $xnew;
        }
        return ['x' => $x, 'fun' => $f($x), 'success' => true];
    }
}
