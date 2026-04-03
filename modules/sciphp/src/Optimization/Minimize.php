<?php

namespace SciPHP\Optimization;

class Minimize
{
    public static function minimize(callable $f, float $x0, ?array $bounds = null, int $max_iter = 200, float $tol = 1e-6): array
    {
        if ($bounds && count($bounds) === 2) {
            [$a, $b] = $bounds;
            $gr = (sqrt(5) - 1) / 2;
            $c = $b - $gr * ($b - $a);
            $d = $a + $gr * ($b - $a);
            $fc = $f($c);
            $fd = $f($d);
            $iter = 0;
            while (abs($b - $a) > $tol && $iter < $max_iter) {
                if ($fc < $fd) {
                    $b = $d;
                    $d = $c;
                    $fd = $fc;
                    $c = $b - $gr * ($b - $a);
                    $fc = $f($c);
                } else {
                    $a = $c;
                    $c = $d;
                    $fc = $fd;
                    $d = $a + $gr * ($b - $a);
                    $fd = $f($d);
                }
                $iter++;
            }
            $x = ($a + $b) / 2;
            return ['x' => $x, 'fun' => $f($x), 'niter' => $iter, 'success' => true];
        }

        // fallback: simple fixed-step search around x0
        $step = 1.0;
        $bestx = $x0;
        $bestf = $f($x0);
        for ($i = 0; $i < $max_iter; $i++) {
            $x1 = $bestx - $step;
            $x2 = $bestx + $step;
            $f1 = $f($x1);
            $f2 = $f($x2);
            if ($f1 < $bestf) { $bestf = $f1; $bestx = $x1; }
            if ($f2 < $bestf) { $bestf = $f2; $bestx = $x2; }
            $step *= 0.9;
            if ($step < $tol) break;
        }
        return ['x' => $bestx, 'fun' => $bestf, 'niter' => $max_iter, 'success' => true];
    }
}
