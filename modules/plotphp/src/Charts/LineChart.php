<?php

namespace PlotPHP\Charts;

use PlotPHP\Core\Axes;

class LineChart
{
    public static function draw(Axes $ax, $x, $y, array $options = [])
    {
        return $ax->plot($x, $y, $options);
    }
}
