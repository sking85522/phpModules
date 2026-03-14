<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\Core\NDArray;

class LU
{
    public static function lu(NDArray $a): array
    {
        $A = $a->getData();
        $n = count($A);
        $L = array_fill(0, $n, array_fill(0, $n, 0.0));
        $U = array_fill(0, $n, array_fill(0, $n, 0.0));

        for ($i = 0; $i < $n; $i++) {
            for ($k = $i; $k < $n; $k++) {
                $sum = 0.0;
                for ($j = 0; $j < $i; $j++) {
                    $sum += $L[$i][$j] * $U[$j][$k];
                }
                $U[$i][$k] = $A[$i][$k] - $sum;
            }
            $L[$i][$i] = 1.0;
            for ($k = $i + 1; $k < $n; $k++) {
                $sum = 0.0;
                for ($j = 0; $j < $i; $j++) {
                    $sum += $L[$k][$j] * $U[$j][$i];
                }
                $L[$k][$i] = ($U[$i][$i] == 0.0) ? 0.0 : (($A[$k][$i] - $sum) / $U[$i][$i]);
            }
        }
        return [new NDArray($L), new NDArray($U)];
    }
}
