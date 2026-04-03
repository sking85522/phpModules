<?php

namespace SciPHP;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;

class FFTPack
{
    private static function to_ndarray($a): NDArray
    {
        return ($a instanceof NDArray) ? $a : np::array($a);
    }

    private static function dft1d(array $x): array
    {
        $n = count($x);
        $out = [];
        $twoPi = 2 * M_PI;
        for ($k = 0; $k < $n; $k++) {
            $real = 0.0; $imag = 0.0;
            for ($t = 0; $t < $n; $t++) {
                $angle = $twoPi * $k * $t / $n;
                $v = $x[$t];
                $vr = is_array($v) ? ($v[0] ?? 0.0) : $v;
                $vi = is_array($v) ? ($v[1] ?? 0.0) : 0.0;
                $real += $vr * cos($angle) + $vi * sin($angle);
                $imag += -$vr * sin($angle) + $vi * cos($angle);
            }
            $out[] = [$real, $imag];
        }
        return $out;
    }

    private static function dct1d(array $x): array
    {
        $n = count($x);
        $out = [];
        for ($k = 0; $k < $n; $k++) {
            $sum = 0.0;
            for ($i = 0; $i < $n; $i++) {
                $sum += $x[$i] * cos(M_PI * $k * (2 * $i + 1) / (2 * $n));
            }
            $out[] = $sum;
        }
        return $out;
    }

    private static function dst1d(array $x): array
    {
        $n = count($x);
        $out = [];
        for ($k = 0; $k < $n; $k++) {
            $sum = 0.0;
            for ($i = 0; $i < $n; $i++) {
                $sum += $x[$i] * sin(M_PI * (k + 1) * (i + 1) / ($n + 1));
            }
            $out[] = $sum;
        }
        return $out;
    }

    public static function cc_diff(...$args)
    {
        return self::diff(...$args);
    }

    public static function cs_diff(...$args)
    {
        return self::diff(...$args);
    }

    public static function dct(...$args)
    {
        $x = $args[0] ?? [];
        return self::dct1d((array)$x);
    }

    public static function dctn(...$args)
    {
        $x = $args[0] ?? [];
        if (!is_array($x) || !is_array($x[0] ?? null)) return self::dct((array)$x);
        $rows = array_map(fn($r) => self::dct1d($r), $x);
        $h = count($rows); $w = count($rows[0] ?? []);
        $out = array_fill(0, $h, array_fill(0, $w, 0.0));
        for ($j = 0; $j < $w; $j++) {
            $col = [];
            for ($i = 0; $i < $h; $i++) $col[] = $rows[$i][$j];
            $cd = self::dct1d($col);
            for ($i = 0; $i < $h; $i++) $out[$i][$j] = $cd[$i];
        }
        return $out;
    }

    public static function diff(...$args)
    {
        $x = $args[0] ?? [];
        $n = (int)($args[1] ?? 1);
        $out = (array)$x;
        for ($k = 0; $k < $n; $k++) {
            $tmp = [];
            for ($i = 1; $i < count($out); $i++) $tmp[] = $out[$i] - $out[$i - 1];
            $out = $tmp;
        }
        return $out;
    }

    public static function dst(...$args)
    {
        $x = $args[0] ?? [];
        return self::dst1d((array)$x);
    }

    public static function dstn(...$args)
    {
        $x = $args[0] ?? [];
        if (!is_array($x) || !is_array($x[0] ?? null)) return self::dst((array)$x);
        $rows = array_map(fn($r) => self::dst1d($r), $x);
        $h = count($rows); $w = count($rows[0] ?? []);
        $out = array_fill(0, $h, array_fill(0, $w, 0.0));
        for ($j = 0; $j < $w; $j++) {
            $col = [];
            for ($i = 0; $i < $h; $i++) $col[] = $rows[$i][$j];
            $cd = self::dst1d($col);
            for ($i = 0; $i < $h; $i++) $out[$i][$j] = $cd[$i];
        }
        return $out;
    }

    public static function fft(...$args)
    {
        return np::fft(self::to_ndarray($args[0] ?? []));
    }

    public static function fft2(...$args)
    {
        $x = $args[0] ?? [];
        if (!is_array($x) || !is_array($x[0] ?? null)) return self::fft($x);
        $rows = array_map(fn($r) => self::dft1d($r), $x);
        $h = count($rows); $w = count($rows[0] ?? []);
        $out = array_fill(0, $h, array_fill(0, $w, [0.0, 0.0]));
        for ($j = 0; $j < $w; $j++) {
            $col = [];
            for ($i = 0; $i < $h; $i++) $col[] = $rows[$i][$j];
            $cd = self::dft1d($col);
            for ($i = 0; $i < $h; $i++) $out[$i][$j] = $cd[$i];
        }
        return $out;
    }

    public static function fftfreq(...$args)
    {
        return FFT::fftfreq(...$args);
    }

    public static function fftn(...$args)
    {
        return self::fft2(...$args);
    }

    public static function hilbert(...$args)
    {
        return $args[0] ?? null;
    }

    public static function idct(...$args)
    {
        return self::dct(...$args);
    }

    public static function idctn(...$args)
    {
        return self::dctn(...$args);
    }

    public static function idst(...$args)
    {
        return self::dst(...$args);
    }

    public static function idstn(...$args)
    {
        return self::dstn(...$args);
    }

    public static function ifft(...$args)
    {
        return np::ifft(self::to_ndarray($args[0] ?? []));
    }

    public static function ifft2(...$args)
    {
        return self::fft2(...$args);
    }

    public static function ifftn(...$args)
    {
        return self::ifft2(...$args);
    }

    public static function ihilbert(...$args)
    {
        return $args[0] ?? null;
    }

    public static function irfft(...$args)
    {
        return self::ifft(...$args);
    }

    public static function itilbert(...$args)
    {
        return $args[0] ?? null;
    }

    public static function next_fast_len(...$args)
    {
        return (int)($args[0] ?? 0);
    }

    public static function rfft(...$args)
    {
        $out = self::fft(...$args);
        $data = $out instanceof NDArray ? $out->getData() : $out;
        $n = count($data);
        return array_slice($data, 0, (int)($n / 2) + 1);
    }

    public static function rfftfreq(...$args)
    {
        return FFT::rfftfreq(...$args);
    }

    public static function sc_diff(...$args) { return self::diff(...$args); }
    public static function ss_diff(...$args) { return self::diff(...$args); }
    public static function shift(...$args)
    {
        $a = self::to_ndarray($args[0] ?? []);
        return np::fftshift($a);
    }
    public static function tilbert(...$args) { return $args[0] ?? null; }

}
