<?php

namespace SciPHP\Optimization;

class Newton
{
    public static function root(callable $f, callable $df, float $x0, int $max_iter = 50, float $tol = 1e-8): array
    {
        $x = $x0;
        for ($i = 0; $i < $max_iter; $i++) {
            $fx = $f($x);
            $dfx = $df($x);
            if ($dfx == 0.0) break;
            $xnew = $x - $fx / $dfx;
            if (abs($xnew - $x) < $tol) {
                $x = $xnew;
                break;
            }
            $x = $xnew;
        }
        return ['x' => $x, 'fun' => $f($x), 'niter' => $max_iter, 'success' => true];
    }
}
