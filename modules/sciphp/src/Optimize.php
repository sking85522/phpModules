<?php

namespace SciPHP;

use SciPHP\Optimization\Minimize;
use SciPHP\Optimization\GradientDescent;
use SciPHP\Optimization\Newton;
use SciPHP\Optimization\CurveFit;
use SciPHP\Optimization\Root;
use SciPHP\Optimization\LeastSquares;

class Optimize
{
    public static function minimize(callable $f, float $x0, ?array $bounds = null) { return Minimize::minimize($f, $x0, $bounds); }
    public static function gradient_descent(callable $f, callable $grad, float $x0) { return GradientDescent::optimize($f, $grad, $x0); }
    public static function newton_root(callable $f, callable $df, float $x0) { return Newton::root($f, $df, $x0); }
    public static function curve_fit(callable $f, array $xdata, array $ydata, array $p0 = null) { return CurveFit::curve_fit($f, $xdata, $ydata, $p0); }
    public static function root(callable $f, float $x0) { return Root::root($f, $x0); }
    public static function least_squares(callable $fun, array $x0) { return LeastSquares::least_squares($fun, $x0); }
}
