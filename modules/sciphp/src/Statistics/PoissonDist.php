<?php

namespace SciPHP\Statistics;

use NumPHP\NumPHP as np;

class PoissonDist extends Distribution
{
    private float $lam;

    public function __construct(float $lam = 1.0)
    {
        $this->lam = $lam;
    }

    public function pdf($x)
    {
        $k = (int)$x;
        if ($k < 0) return 0.0;
        return exp(-$this->lam) * pow($this->lam, $k) / self::fact($k);
    }

    public function cdf($x)
    {
        $k = (int)$x;
        $sum = 0.0;
        for ($i = 0; $i <= $k; $i++) {
            $sum += $this->pdf($i);
        }
        return $sum;
    }

    public function rvs(?array $size = null)
    {
        return np::poisson($this->lam, $size);
    }

    private static function fact(int $n): float
    {
        $f = 1.0;
        for ($i = 2; $i <= $n; $i++) $f *= $i;
        return $f;
    }
}
