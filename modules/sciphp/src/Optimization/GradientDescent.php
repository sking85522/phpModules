<?php

namespace SciPHP\Optimization;

class GradientDescent
{
    public static function optimize(callable $f, callable $grad, float $x0, float $lr = 0.1, int $max_iter = 200, float $tol = 1e-6): array
    {
        $x = $x0;
        for ($i = 0; $i < $max_iter; $i++) {
            $g = $grad($x);
            $xnew = $x - $lr * $g;
            if (abs($xnew - $x) < $tol) {
                $x = $xnew;
                break;
            }
            $x = $xnew;
        }
        return ['x' => $x, 'fun' => $f($x), 'niter' => $max_iter, 'success' => true];
    }
}
