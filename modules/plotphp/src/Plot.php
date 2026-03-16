<?php

namespace PlotPHP;

/**
 * Main facade for the PlotPHP library, similar to matplotlib.pyplot.
 */
class Plot
{
    private static ?Figure $currentFigure = null;

    /**
     * Create a new figure.
     */
    public static function figure(array $figsize = [640, 480]): Figure
    {
        self::$currentFigure = new Figure($figsize);
        return self::$currentFigure;
    }

    /**
     * Save the current figure to a file.
     */
    public static function savefig(string $filename): void
    {
        if (self::$currentFigure) {
            self::$currentFigure->savefig($filename);
        }
    }
}