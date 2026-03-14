<?php

namespace SciPHP\Signal;

use NumPHP\Core\NDArray;

class Resample
{
    public static function resample(NDArray $x, int $num): NDArray
    {
        $data = $x->getData();
        $n = count($data);
        if ($n === 0 || $num <= 0) {
            return new NDArray([]);
        }
        if ($n === 1) {
            return new NDArray(array_fill(0, $num, $data[0]));
        }
        $out = [];
        for ($i = 0; $i < $num; $i++) {
            $t = ($i * ($n - 1)) / ($num - 1);
            $i0 = (int) floor($t);
            $i1 = min($i0 + 1, $n - 1);
            $frac = $t - $i0;
            $out[] = (1 - $frac) * $data[$i0] + $frac * $data[$i1];
        }
        return new NDArray($out);
    }
}
