<?php

namespace PlotPHP\Charts;

use PlotPHP\Core\Axes;

class ScatterPlot
{
    public static function draw(Axes $ax, $x, $y, array $options = [])
    {
        return $ax->scatter($x, $y, $options);
    }
}
