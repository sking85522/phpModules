<?php

namespace SciPHP\Statistics;

use NumPHP\NumPHP as np;

class HypothesisTest
{
    public static function ttest_1samp($a, float $popmean = 0.0): array
    {
        $x = ($a instanceof \NumPHP\Core\NDArray) ? $a : np::array($a);
        $mean = np::mean($x);
        $std = np::std($x);
        $n = $x->getSize();
        $t = ($std == 0.0) ? 0.0 : (($mean - $popmean) / ($std / sqrt($n)));
        return [$t, null];
    }
}
