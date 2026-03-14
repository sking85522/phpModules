<?php

namespace SciPHP\Statistics;

use NumPHP\NumPHP as np;

class BinomialDist extends Distribution
{
    private int $n;
    private float $p;

    public function __construct(int $n, float $p)
    {
        $this->n = $n;
        $this->p = $p;
    }

    public function pdf($x)
    {
        $k = (int)$x;
        if ($k < 0 || $k > $this->n) return 0.0;
        return $this->comb($this->n, $k) * pow($this->p, $k) * pow(1 - $this->p, $this->n - $k);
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
        return np::binomial($this->n, $this->p, $size);
    }

    private function comb(int $n, int $k): float
    {
        if ($k < 0 || $k > $n) return 0.0;
        $k = min($k, $n - $k);
        $c = 1.0;
        for ($i = 1; $i <= $k; $i++) {
            $c *= ($n - ($k - $i)) / $i;
        }
        return $c;
    }
}
