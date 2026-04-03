<?php

namespace SciPHP\Statistics;

class Regression
{
    public static function linregress(array $x, array $y): array
    {
        $n = count($x);
        if ($n === 0 || $n !== count($y)) {
            return ['slope' => 0.0, 'intercept' => 0.0, 'rvalue' => 0.0];
        }
        $sx = array_sum($x);
        $sy = array_sum($y);
        $sxx = 0.0; $syy = 0.0; $sxy = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $dx = $x[$i] - $sx / $n;
            $dy = $y[$i] - $sy / $n;
            $sxx += $dx * $dx;
            $syy += $dy * $dy;
            $sxy += $dx * $dy;
        }
        $slope = ($sxx == 0.0) ? 0.0 : ($sxy / $sxx);
        $intercept = ($sy / $n) - $slope * ($sx / $n);
        $rvalue = ($sxx == 0.0 || $syy == 0.0) ? 0.0 : ($sxy / sqrt($sxx * $syy));
        return ['slope' => $slope, 'intercept' => $intercept, 'rvalue' => $rvalue];
    }
}
