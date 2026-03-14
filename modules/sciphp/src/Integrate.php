<?php

namespace SciPHP;

class Integrate
{
    public static function quad(callable $f, float $a, float $b, int $n = 1000): float
    {
        $h = ($b - $a) / $n;
        $sum = 0.5 * ($f($a) + $f($b));
        for ($i = 1; $i < $n; $i++) {
            $sum += $f($a + $i * $h);
        }
        return $sum * $h;
    }

    public static function simps(array $y, ?array $x = null): float
    {
        $n = count($y);
        if ($n < 2) return 0.0;
        if ($x === null) {
            $h = 1.0;
        } else {
            $h = ($x[$n - 1] - $x[0]) / ($n - 1);
        }
        $sum = $y[0] + $y[$n - 1];
        for ($i = 1; $i < $n - 1; $i++) {
            $sum += ($i % 2 === 0 ? 2 : 4) * $y[$i];
        }
        return $sum * $h / 3.0;
    }

    public static function trapezoid(array $y, ?array $x = null): float
    {
        $n = count($y);
        if ($n < 2) return 0.0;
        $sum = 0.0;
        for ($i = 1; $i < $n; $i++) {
            $dx = ($x === null) ? 1.0 : ($x[$i] - $x[$i - 1]);
            $sum += 0.5 * ($y[$i] + $y[$i - 1]) * $dx;
        }
        return $sum;
    }

    public static function cumulative_trapezoid(array $y, ?array $x = null): array
    {
        $n = count($y);
        $out = [];
        $acc = 0.0;
        for ($i = 1; $i < $n; $i++) {
            $dx = ($x === null) ? 1.0 : ($x[$i] - $x[$i - 1]);
            $acc += 0.5 * ($y[$i] + $y[$i - 1]) * $dx;
            $out[] = $acc;
        }
        return $out;
    }

    public static function odeint(callable $f, $y0, array $t): array
    {
        $y = $y0;
        $out = [$y0];
        $n = count($t);
        for ($i = 1; $i < $n; $i++) {
            $dt = $t[$i] - $t[$i - 1];
            $dy = $f($y, $t[$i - 1]);
            $y = $y + $dt * $dy;
            $out[] = $y;
        }
        return $out;
    }

    public static function solve_ivp(callable $f, array $t_span, $y0, int $n = 100): array
    {
        $t0 = $t_span[0];
        $t1 = $t_span[1];
        $dt = ($t1 - $t0) / $n;
        $t = $t0;
        $y = $y0;
        $ts = [$t0];
        $ys = [$y0];
        for ($i = 0; $i < $n; $i++) {
            $dy = $f($t, $y);
            $y = $y + $dt * $dy;
            $t = $t + $dt;
            $ts[] = $t;
            $ys[] = $y;
        }
        return ['t' => $ts, 'y' => $ys];
    }

    public static function fixed_quad(callable $f, float $a, float $b, int $n = 50): float
    {
        return self::quad($f, $a, $b, $n);
    }

    public static function romberg(callable $f, float $a, float $b, int $n = 6): float
    {
        return self::quad($f, $a, $b, 2 ** $n);
    }

    public static function dblquad(callable $f, float $a, float $b, callable $gfun, callable $hfun, int $n = 40): float
    {
        $sum = 0.0;
        $hx = ($b - $a) / $n;
        for ($i = 0; $i <= $n; $i++) {
            $x = $a + $i * $hx;
            $g = $gfun($x);
            $h = $hfun($x);
            $sum += self::quad(fn($y) => $f($y, $x), $g, $h, $n);
        }
        return $sum * $hx;
    }

    public static function tplquad(callable $f, float $a, float $b, callable $gfun, callable $hfun, callable $qfun, callable $rfun, int $n = 20): float
    {
        $sum = 0.0;
        $hx = ($b - $a) / $n;
        for ($i = 0; $i <= $n; $i++) {
            $x = $a + $i * $hx;
            $g = $gfun($x);
            $h = $hfun($x);
            $sum += self::dblquad(fn($z, $y) => $f($z, $y, $x), $g, $h, $qfun, $rfun, $n);
        }
        return $sum * $hx;
    }
}
