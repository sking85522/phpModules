<?php

namespace PlotPHP\Charts;

use PlotPHP\Core\Axes;

class Histogram
{
    public static function draw(Axes $ax, $x, int $bins = 10, array $options = [])
    {
        return $ax->hist($x, $bins, $options);
    }
}
