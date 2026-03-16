<?php

namespace SciPHP;

class Constants
{
    public const PI = M_PI;
    public const E = M_E;
    public const GOLDEN = 1.618033988749895;
    public const C = 299792458.0;
    public const MU_0 = 1.2566370614e-6;
    public const EPSILON_0 = 8.854187817e-12;
    public const H = 6.62607015e-34;
    public const G = 6.67430e-11;
    public const STANDARD_G = 9.80665;

    public static function convert_temperature(float $val, string $old, string $new): float
        {
            $kelvin = match(strtolower($old)) {
                'c', 'celsius' => $val + 273.15,
                'f', 'fahrenheit' => ($val + 459.67) * 5/9,
                'k', 'kelvin' => $val,
                default => $val
            };
            return match(strtolower($new)) {
                'c', 'celsius' => $kelvin - 273.15,
                'f', 'fahrenheit' => $kelvin * 9/5 - 459.67,
                'k', 'kelvin' => $kelvin,
                default => $kelvin
            };
        }

    public static function lambda2nu(float $lambda): float { return self::C / $lambda; }

    public static function nu2lambda(float $nu): float { return self::C / $nu; }

    public static function find(...$args)
    {
        $key = $args[0] ?? '';
        $map = [
            'pi' => self::PI,
            'e' => self::E,
            'golden' => self::GOLDEN,
            'c' => self::C,
            'mu_0' => self::MU_0,
            'epsilon_0' => self::EPSILON_0,
            'h' => self::H,
            'g' => self::G,
            'standard_g' => self::STANDARD_G,
        ];
        $k = strtolower((string)$key);
        return $map[$k] ?? null;
    }

    public static function precision(...$args)
    {
        return 0.0;
    }

    public static function unit(...$args)
    {
        return (string)($args[0] ?? '');
    }

    public static function value(...$args)
    {
        return self::find(...$args);
    }
}
