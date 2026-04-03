<?php

namespace SciPHP\Statistics;

use NumPHP\NumPHP as np;

class NormalDist extends Distribution
{
    private float $mu;
    private float $sigma;

    public function __construct(float $mu = 0.0, float $sigma = 1.0)
    {
        $this->mu = $mu;
        $this->sigma = $sigma;
    }

    public function pdf($x)
    {
        $coef = 1.0 / ($this->sigma * sqrt(2 * M_PI));
        $z = ($x - $this->mu) / $this->sigma;
        return $coef * exp(-0.5 * $z * $z);
    }

    public function cdf($x)
    {
        $z = ($x - $this->mu) / ($this->sigma * sqrt(2));
        return 0.5 * (1 + self::erf($z));
    }

    public function rvs(?array $size = null)
    {
        return np::normal($this->mu, $this->sigma, $size);
    }

    private static function erf($x): float
    {
        // Abramowitz and Stegun approximation
        $sign = ($x < 0) ? -1 : 1;
        $x = abs($x);
        $t = 1.0 / (1.0 + 0.3275911 * $x);
        $a1 = 0.254829592;
        $a2 = -0.284496736;
        $a3 = 1.421413741;
        $a4 = -1.453152027;
        $a5 = 1.061405429;
        $y = 1.0 - (((((($a5 * $t + $a4) * $t) + $a3) * $t + $a2) * $t + $a1) * $t) * exp(-$x * $x);
        return $sign * $y;
    }
}
