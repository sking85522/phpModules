<?php

namespace SciPHP;

use NumPHP\Core\NDArray;

class Integrate
{
    public static function trapezoid($y, $x = null, $dx = 1.0): float
        {
            $data = $y instanceof NDArray ? $y->getData() : (array)$y;
            $n = count($data);
            if ($n < 2) return 0.0;
    
            if ($x !== null) {
                $x_data = $x instanceof NDArray ? $x->getData() : (array)$x;
                $res = 0;
                for ($i = 0; $i < $n - 1; $i++) {
                    $res += ($x_data[$i+1] - $x_data[$i]) * ($data[$i] + $data[$i+1]) / 2.0;
                }
                return $res;
            }
    
            return (array_sum($data) - ($data[0] + $data[$n-1]) / 2.0) * $dx;
        }

    public static function simpson($y, $x = null, $dx = 1.0): float
        {
            $data = $y instanceof NDArray ? $y->getData() : (array)$y;
            $n = count($data);
            if ($n < 3) return self::trapezoid($y, $x, $dx);
    
            if ($x !== null) {
                $x_data = $x instanceof NDArray ? $x->getData() : (array)$x;
                $dx = ($x_data[$n-1] - $x_data[0]) / ($n - 1);
            }
    
            $res = $data[0] + $data[$n-1];
            for ($i = 1; $i < $n - 1; $i++) {
                $res += ($i % 2 === 1) ? 4 * $data[$i] : 2 * $data[$i];
            }
    
            return $res * $dx / 3.0;
        }

    public static function cumulative_simpson($y, $x = null, $dx = 1.0, $initial = 0.0): array
        {
            $data = $y instanceof NDArray ? $y->getData() : (array)$y;
            $n = count($data);
            $res = [(float)$initial];
            $current = (float)$initial;
            $x_data = ($x !== null) ? ($x instanceof NDArray ? $x->getData() : (array)$x) : null;
    
            for ($i = 0; $i < $n - 1; $i += 2) {
                if ($i + 2 < $n) {
                    $h1 = $x_data ? ($x_data[$i+1] - $x_data[$i]) : $dx;
                    $h2 = $x_data ? ($x_data[$i+2] - $x_data[$i+1]) : $dx;
    
                    // Simpson's rule for unequal segments
                    $area = ($h1 + $h2) / 6.0 * (
                        (2.0 - $h2/$h1) * $data[$i] +
                        (pow($h1 + $h2, 2) / ($h1 * $h2)) * $data[$i+1] +
                        (2.0 - $h1/$h2) * $data[$i+2]
                    );
    
                    // Approximate intermediate value using trapezoid for the first sub-step
                    $mid_area = self::trapezoid([$data[$i], $data[$i+1]], $x_data ? [$x_data[$i], $x_data[$i+1]] : null, $dx);
                    $res[] = $current + $mid_area;
                    $current += $area;
                    $res[] = $current;
                } else {
                    // Only one segment left
                    $area = self::trapezoid([$data[$i], $data[$i+1]], $x_data ? [$x_data[$i], $x_data[$i+1]] : null, $dx);
                    $current += $area;
                    $res[] = $current;
                }
            }
            return $res;
        }

    public static function cumulative_trapezoid($y, $x = null, $dx = 1.0, $initial = null): array
        {
            $data = $y instanceof NDArray ? $y->getData() : (array)$y;
            $n = count($data);
            $res = ($initial !== null) ? [(float)$initial] : [];
            $current = ($initial !== null) ? (float)$initial : 0.0;
            $x_data = ($x !== null) ? ($x instanceof NDArray ? $x->getData() : (array)$x) : null;
    
            for ($i = 0; $i < $n - 1; $i++) {
                $step_dx = $x_data ? ($x_data[$i+1] - $x_data[$i]) : $dx;
                $current += $step_dx * ($data[$i] + $data[$i+1]) / 2.0;
                $res[] = $current;
            }
            return $res;
        }

    public static function quad(callable $f, float $a, float $b, int $n = 1000): float
        {
            $h = ($b - $a) / $n;
            $res = ($f($a) + $f($b)) / 2.0;
            for ($i = 1; $i < $n; $i++) {
                $res += $f($a + $i * $h);
            }
            return $res * $h;
        }

    public static function romb($y, $dx = 1.0): float
        {
            $data = $y instanceof NDArray ? $y->getData() : (array)$y;
            $n = count($data) - 1;
            $k = (int)log($n, 2);
            $R = [];
            $h = (float)$n * $dx;
            $R[0][0] = ($data[0] + $data[$n]) * $h / 2.0;
    
            for ($i = 1; $i <= $k; $i++) {
                $h /= 2.0;
                $sum = 0;
                $step = (int)pow(2, $k - $i);
                for ($j = 1; $j <= pow(2, $i-1); $j++) {
                    $sum += $data[(2 * $j - 1) * $step];
                }
                $R[$i][0] = $R[$i-1][0] / 2.0 + $sum * $h;
                for ($j = 1; $j <= $i; $j++) {
                    $R[$i][$j] = $R[$i][$j-1] + ($R[$i][$j-1] - $R[$i-1][$j-1]) / (pow(4, $j) - 1);
                }
            }
            return $R[$k][$k];
        }

    public static function dblquad(callable $func, float $a, float $b, callable $gfun, callable $hfun): float
        {
            return self::quad(fn($x) => self::quad(fn($y) => $func($y, $x), $gfun($x), $hfun($x)), $a, $b);
        }

    public static function tplquad(callable $func, float $a, float $b, callable $gfun, callable $hfun, callable $qfun, callable $rfun): float
        {
            return self::quad(fn($x) => self::dblquad(fn($y, $z) => $func($z, $y, $x), $gfun($x), $hfun($x), fn($y) => $qfun($x, $y), fn($y) => $rfun($x, $y)), $a, $b);
        }

    public static function nquad(callable $func, array $ranges): float
        {
            $ranges = array_reverse($ranges);
            $f = $func;
            foreach ($ranges as $range) {
                $low = $range[0];
                $high = $range[1];
                $inner_f = $f;
                $f = function(...$args) use ($inner_f, $low, $high) {
                    return self::quad(fn($x) => $inner_f($x, ...$args), $low, $high);
                };
            }
            return $f();
        }

    public static function fixed_quad(callable $f, float $a, float $b, int $n = 5): float
        {
            $nodes = [
                2 => [-0.5773502692, 0.5773502692],
                3 => [-0.7745966692, 0.0, 0.7745966692],
                5 => [-0.9061798459, -0.5384693101, 0.0, 0.5384693101, 0.9061798459]
            ];
            $weights = [
                2 => [1.0, 1.0],
                3 => [0.5555555556, 0.8888888889, 0.5555555556],
                5 => [0.2369268850, 0.4786286705, 0.5688888889, 0.4786286705, 0.2369268850]
            ];
    
            $order = isset($nodes[$n]) ? $n : 5;
            $x = $nodes[$order];
            $w = $weights[$order];
    
            $res = 0;
            $center = ($b + $a) / 2.0;
            $half_width = ($b - $a) / 2.0;
            foreach ($x as $i => $node) {
                $res += $w[$i] * $f($center + $half_width * $node);
            }
            return $res * $half_width;
        }

    public static function quad_vec(callable $f, float $a, float $b): array
        {
            $sample = $f($a);
            if (!is_array($sample)) return [self::quad($f, $a, $b)];
    
            $dim = count($sample);
            $res = [];
            for ($i = 0; $i < $dim; $i++) {
                $res[] = self::quad(fn($t) => $f($t)[$i], $a, $b);
            }
            return $res;
        }

    public static function solve_ivp(callable $fun, array $t_span, array $y0): array
        {
            $t = $t_span[0];
            $tf = $t_span[1];
            $h = 0.01;
            $y = $y0;
            $ts = [$t];
            $ys = [$y];
    
            while ($t < $tf) {
                $k1 = $fun($t, $y);
                $k2 = $fun($t + $h/2, array_map(fn($yi, $k1i) => $yi + $h/2 * $k1i, $y, $k1));
                $k3 = $fun($t + $h/2, array_map(fn($yi, $k2i) => $yi + $h/2 * $k2i, $y, $k2));
                $k4 = $fun($t + $h, array_map(fn($yi, $k3i) => $yi + $h * $k3i, $y, $k3));
    
                foreach ($y as $i => &$yi) {
                    $yi += $h/6 * ($k1[$i] + 2*$k2[$i] + 2*$k3[$i] + $k4[$i]);
                }
                $t += $h;
                $ts[] = $t;
                $ys[] = $y;
            }
            return ['t' => $ts, 'y' => $ys];
        }

    public static function solve_bvp(callable $fun, callable $bc, array $x, array $y): array
        {
            return ['x' => $x, 'y' => $y, 'status' => 0, 'message' => 'Placeholder implementation'];
        }

    public static function newton_cotes(int $rn, int $equal = 0): array
        {
            return [];
        }

    public static function nsum(callable $f, int $a, int $b): float
        {
            $sum = 0;
            for ($i = $a; $i <= $b; $i++) {
                $sum += $f($i);
            }
            return $sum;
        }

    public static function tanhsinh(callable $f, float $a, float $b): float
        {
            return self::quad($f, $a, $b);
        }

    public static function cubature(...$args)
    {
        return null;
    }

    public static function lebedev_rule(...$args)
    {
        return null;
    }

    public static function odeint(...$args)
    {
        return null;
    }

    public static function qmc_quad(...$args)
    {
        return null;
    }
}
