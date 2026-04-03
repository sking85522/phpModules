<?php

namespace PlotPHP\Charts;

use PlotPHP\Core\Axes;

class PieChart
{
    public static function draw(Axes $ax, $x, array $options = [])
    {
        return $ax->pie($x, $options);
    }
}
