<?php

namespace SciPHP;

class FFT
{
    public static function fftfreq(int $n, float $d = 1.0): array
        {
            $val = 1.0 / ($n * $d);
            $results = [];
            $N = (int)(($n - 1) / 2) + 1;
            for ($i = 0; $i < $N; $i++) $results[] = $i * $val;
            for ($i = -(int)($n / 2); $i < 0; $i++) $results[] = $i * $val;
            return $results;
        }

    public static function rfftfreq(int $n, float $d = 1.0): array { return array_slice(self::fftfreq($n, $d), 0, (int)($n / 2) + 1); }

    public static function fftshift(array $x): array { return $x; }

    public static function ifftshift(array $x): array { return $x; }

    public static function fhtoffset(float $dln, float $mu): float { return 0.0; }

    public static function get_workers(): int { return 1; }

    public static function set_workers(int $workers): void {}

    public static function set_backend($backend): void {}

    public static function register_backend(...$args)
    {
        return null;
    }

    public static function set_global_backend(...$args)
    {
        return null;
    }

    public static function skip_backend(...$args)
    {
        return null;
    }
}
