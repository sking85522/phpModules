<?php

namespace NumPHP\Utils;

class Complex
{
    public static function from($v): array
    {
        if (is_array($v) && count($v) >= 2 && is_numeric($v[0]) && is_numeric($v[1])) {
            return [(float)$v[0], (float)$v[1]];
        }
        return [(float)$v, 0.0];
    }

    public static function add($a, $b): array
    {
        [$ar, $ai] = self::from($a);
        [$br, $bi] = self::from($b);
        return [$ar + $br, $ai + $bi];
    }

    public static function sub($a, $b): array
    {
        [$ar, $ai] = self::from($a);
        [$br, $bi] = self::from($b);
        return [$ar - $br, $ai - $bi];
    }

    public static function mul($a, $b): array
    {
        [$ar, $ai] = self::from($a);
        [$br, $bi] = self::from($b);
        return [$ar * $br - $ai * $bi, $ar * $bi + $ai * $br];
    }

    public static function div($a, $b): array
    {
        [$ar, $ai] = self::from($a);
        [$br, $bi] = self::from($b);
        $den = $br * $br + $bi * $bi;
        if ($den == 0.0) return [INF, INF];
        return [($ar * $br + $ai * $bi) / $den, ($ai * $br - $ar * $bi) / $den];
    }

    public static function abs($a): float
    {
        [$ar, $ai] = self::from($a);
        return sqrt($ar * $ar + $ai * $ai);
    }

    public static function conj($a): array
    {
        [$ar, $ai] = self::from($a);
        return [$ar, -$ai];
    }

    public static function real($a): float
    {
        [$ar, $ai] = self::from($a);
        return $ar;
    }

    public static function imag($a): float
    {
        [$ar, $ai] = self::from($a);
        return $ai;
    }

    public static function exp($a): array
    {
        [$ar, $ai] = self::from($a);
        $e = exp($ar);
        return [$e * cos($ai), $e * sin($ai)];
    }

    public static function log($a): array
    {
        [$ar, $ai] = self::from($a);
        $r = sqrt($ar * $ar + $ai * $ai);
        $theta = atan2($ai, $ar);
        return [log($r), $theta];
    }

    public static function sin($a): array
    {
        [$x, $y] = self::from($a);
        return [sin($x) * cosh($y), cos($x) * sinh($y)];
    }

    public static function cos($a): array
    {
        [$x, $y] = self::from($a);
        return [cos($x) * cosh($y), -sin($x) * sinh($y)];
    }

    public static function tan($a): array
    {
        return self::div(self::sin($a), self::cos($a));
    }

    public static function sinh($a): array
    {
        [$x, $y] = self::from($a);
        return [sinh($x) * cos($y), cosh($x) * sin($y)];
    }

    public static function cosh($a): array
    {
        [$x, $y] = self::from($a);
        return [cosh($x) * cos($y), sinh($x) * sin($y)];
    }

    public static function tanh($a): array
    {
        return self::div(self::sinh($a), self::cosh($a));
    }
}
