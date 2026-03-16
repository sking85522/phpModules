<?php

namespace NumPHP\SignalProcessing;

use NumPHP\Core\NDArray;

class Fftfreq
{
    /**
     * fftfreq
     *
     * @param mixed ...$args
     * @return mixed
     */
    public static function fftfreq(...$args)
    {
        $n = (int)($args[0] ?? 0);
        $d = (float)($args[1] ?? 1.0);
        if ($n <= 0) return [];
        $val = 1.0 / ($n * $d);
        $results = [];
        $N = (int)(($n - 1) / 2) + 1;
        for ($i = 0; $i < $N; $i++) $results[] = $i * $val;
        for ($i = -(int)($n / 2); $i < 0; $i++) $results[] = $i * $val;
        return $results;
    }
}
