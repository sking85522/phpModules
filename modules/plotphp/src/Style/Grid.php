<?php

namespace PlotPHP\Style;

class Grid
{
    public static function defaultStyle(): array
    {
        $theme = Theme::current();
        return ['color' => $theme['grid'] ?? '#e0e0e0', 'visible' => true];
    }
}
