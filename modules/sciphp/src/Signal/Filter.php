<?php

namespace SciPHP\Signal;

use NumPHP\Core\NDArray;

class Filter
{
    public static function moving_average(NDArray $x, int $window = 3): NDArray
    {
        $data = $x->getData();
        $n = count($data);
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $sum = 0.0;
            $count = 0;
            for ($j = max(0, $i - $window + 1); $j <= $i; $j++) {
                $sum += $data[$j];
                $count++;
            }
            $out[] = $count > 0 ? $sum / $count : 0.0;
        }
        return new NDArray($out);
    }

    public static function lowpass(NDArray $x, float $alpha = 0.2): NDArray
    {
        $data = $x->getData();
        $out = [];
        $y = 0.0;
        foreach ($data as $v) {
            $y = $alpha * $v + (1 - $alpha) * $y;
            $out[] = $y;
        }
        return new NDArray($out);
    }

    public static function filtfilt(NDArray $x, float $alpha = 0.2): NDArray
    {
        $fwd = self::lowpass($x, $alpha)->getData();
        $rev = array_reverse($fwd);
        $tmp = new NDArray($rev);
        $bwd = self::lowpass($tmp, $alpha)->getData();
        return new NDArray(array_reverse($bwd));
    }
}
