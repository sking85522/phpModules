<?php

namespace NumPHP\Indexing;

class Slice
{
    public static function slice($start = null, $stop = null, $step = 1): array
    {
        return ['start' => $start, 'stop' => $stop, 'step' => $step];
    }
}
