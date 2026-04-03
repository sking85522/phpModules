<?php

namespace PlotPHP\Charts;

use PlotPHP\Core\Axes;

class BarChart
{
    public static function draw(Axes $ax, $x, $height, array $options = [])
    {
        return $ax->bar($x, $height, $options);
    }

    public static function drawh(Axes $ax, $y, $width, array $options = [])
    {
        return $ax->barh($y, $width, $options);
    }
}
