<?php

namespace SciPHP;

use SciPHP\Interpolation\Linear;
use SciPHP\Interpolation\Cubic;
use SciPHP\Interpolation\Spline;

class Interpolate
{
    public static function interp1d(array $x, array $y, float $xi): float
    {
        return Linear::interp1d($x, $y, $xi);
    }

    public static function interp1d_array(array $x, array $y, array $xi): array
    {
        return Linear::interp1d_array($x, $y, $xi);
    }

    public static function spline(array $x, array $y, float $xi): float
    {
        return Cubic::cubic_spline($x, $y, $xi);
    }

    public static function splrep(array $x, array $y): array
    {
        return Spline::splrep($x, $y);
    }

    public static function splev(array $tck, float $xi): float
    {
        return Spline::splev($tck, $xi);
    }

    public static function splint(array $tck, float $a, float $b): float
    {
        return Spline::splint($tck, $a, $b);
    }

    public static function splder(array $tck): array
    {
        return Spline::splder($tck);
    }

    public static function splantider(array $tck): array
    {
        return Spline::splantider($tck);
    }

    public static function interp2d(array $x, array $y, array $z, float $xi, float $yi): float
    {
        $nx = count($x);
        $ny = count($y);
        if ($nx === 0 || $ny === 0) return 0.0;
        $ix = max(0, min($nx - 2, array_search(max(array_filter($x, fn($v)=>$v<= $xi)), $x, true) ?: 0));
        $iy = max(0, min($ny - 2, array_search(max(array_filter($y, fn($v)=>$v<= $yi)), $y, true) ?: 0));
        $x0 = $x[$ix]; $x1 = $x[$ix+1];
        $y0 = $y[$iy]; $y1 = $y[$iy+1];
        $tx = ($xi - $x0) / ($x1 - $x0);
        $ty = ($yi - $y0) / ($y1 - $y0);
        $z00 = $z[$iy][$ix]; $z10 = $z[$iy][$ix+1];
        $z01 = $z[$iy+1][$ix]; $z11 = $z[$iy+1][$ix+1];
        return (1-$tx)*(1-$ty)*$z00 + $tx*(1-$ty)*$z10 + (1-$tx)*$ty*$z01 + $tx*$ty*$z11;
    }

    public static function barycentric_interpolate(array $x, array $y, float $xi): float
    {
        return self::interp1d($x, $y, $xi);
    }

    public static function lagrange(array $x, array $y, float $xi): float
    {
        $n = count($x);
        $sum = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $term = $y[$i];
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) continue;
                $term *= ($xi - $x[$j]) / ($x[$i] - $x[$j]);
            }
            $sum += $term;
        }
        return $sum;
    }

    public static function pchip(array $x, array $y, float $xi): float
    {
        return self::interp1d($x, $y, $xi);
    }

    public static function akima(array $x, array $y, float $xi): float
    {
        return self::interp1d($x, $y, $xi);
    }

    public static function griddata(array $points, array $values, array $xi): float
    {
        // nearest neighbor
        $best = 0;
        $bestd = INF;
        foreach ($points as $i => $p) {
            $d = ($p[0]-$xi[0])**2 + ($p[1]-$xi[1])**2;
            if ($d < $bestd) { $bestd = $d; $best = $i; }
        }
        return $values[$best] ?? 0.0;
    }

    // SciPy-style class/function placeholders
    public static function make_interp_spline(array $x, array $y): array { return ['x' => $x, 'y' => $y]; }
    public static function BSpline(...$args) { return null; }
    public static function CubicSpline(array $x, array $y, float $xi) { return self::spline($x, $y, $xi); }
    public static function PchipInterpolator(array $x, array $y, float $xi) { return self::pchip($x, $y, $xi); }
    public static function Akima1DInterpolator(array $x, array $y, float $xi) { return self::akima($x, $y, $xi); }
    public static function BarycentricInterpolator(array $x, array $y, float $xi) { return self::barycentric_interpolate($x, $y, $xi); }
    public static function KroghInterpolator(array $x, array $y, float $xi) { return self::lagrange($x, $y, $xi); }
    public static function InterpolatedUnivariateSpline(array $x, array $y, float $xi) { return self::spline($x, $y, $xi); }
    public static function UnivariateSpline(array $x, array $y, float $xi) { return self::spline($x, $y, $xi); }
    public static function LSQUnivariateSpline(array $x, array $y, float $xi) { return self::spline($x, $y, $xi); }
    public static function RectBivariateSpline(array $x, array $y, array $z, float $xi, float $yi) { return self::interp2d($x, $y, $z, $xi, $yi); }
    public static function SmoothBivariateSpline(array $x, array $y, array $z, float $xi, float $yi) { return self::interp2d($x, $y, $z, $xi, $yi); }
    public static function RegularGridInterpolator(array $points, array $values, array $xi) { return self::griddata($points, $values, $xi); }
    public static function NearestNDInterpolator(array $points, array $values, array $xi) { return self::griddata($points, $values, $xi); }
    public static function LinearNDInterpolator(array $points, array $values, array $xi) { return self::griddata($points, $values, $xi); }
    public static function CloughTocher2DInterpolator(array $points, array $values, array $xi) { return self::griddata($points, $values, $xi); }
    public static function Rbf(array $x, array $y, array $z, float $xi, float $yi) { return self::interp2d($x, $y, $z, $xi, $yi); }
    public static function RBFInterpolator(array $points, array $values, array $xi) { return self::griddata($points, $values, $xi); }
    public static function interpn(array $points, array $values, array $xi) { return self::griddata($points, $values, $xi); }
    public static function pchip_interpolate(array $x, array $y, float $xi) { return self::pchip($x, $y, $xi); }
    public static function akima_interpolate(array $x, array $y, float $xi) { return self::akima($x, $y, $xi); }
    public static function barycentric(array $x, array $y, float $xi) { return self::barycentric_interpolate($x, $y, $xi); }
    public static function lagrange_interpolate(array $x, array $y, float $xi) { return self::lagrange($x, $y, $xi); }
}
