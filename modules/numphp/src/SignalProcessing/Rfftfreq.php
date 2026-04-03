<?php

namespace NumPHP\SignalProcessing;

use NumPHP\Core\NDArray;

class Rfftfreq
{
    /**
     * rfftfreq
     *
     * @param mixed ...$args
     * @return mixed
     */
    public static function rfftfreq(...$args)
    {
        $n = (int)($args[0] ?? 0);
        $d = (float)($args[1] ?? 1.0);
        if ($n <= 0) return [];
        $val = 1.0 / ($n * $d);
        $results = [];
        $N = (int)($n / 2) + 1;
        for ($i = 0; $i < $N; $i++) $results[] = $i * $val;
        return $results;
    }
}
