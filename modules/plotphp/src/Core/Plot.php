<?php

namespace PlotPHP\Core;

use PlotPHP\Artists\Line2D;
use NumPHP\NumPHP as np;
use SciPHP\Stats as spStats;

class Plot
{
    private static ?Figure $currentFigure = null;
    private static ?Axes $currentAxes = null;

    public static function figure(array $figsize = [640, 480]): Figure
    {
        self::$currentFigure = new Figure($figsize);
        self::$currentAxes = null;
        return self::$currentFigure;
    }

    public static function gca(): Axes
    {
        if (!self::$currentFigure) {
            self::figure();
        }
        if (!self::$currentAxes) {
            self::$currentAxes = self::$currentFigure->add_subplot();
        }
        return self::$currentAxes;
    }

    public static function plot($x, $y, array $options = []): Line2D
    {
        return self::gca()->plot($x, $y, $options);
    }

    public static function scatter($x, $y, array $options = [])
    {
        return self::gca()->scatter($x, $y, $options);
    }

    public static function bar($x, $height, array $options = [])
    {
        return self::gca()->bar($x, $height, $options);
    }

    public static function barh($y, $width, array $options = [])
    {
        return self::gca()->barh($y, $width, $options);
    }

    public static function hist($x, int $bins = 10, array $options = []): Line2D
    {
        return self::gca()->hist($x, $bins, $options);
    }

    public static function pie($x, array $options = [])
    {
        return self::gca()->pie($x, $options);
    }

    public static function imshow($img, array $options = [])
    {
        return self::gca()->imshow($img, $options);
    }

    public static function contour($z, array $options = [])
    {
        return self::gca()->contour($z, $options);
    }

    public static function contourf($z, array $options = [])
    {
        return self::gca()->contourf($z, $options);
    }

    public static function pcolormesh($z, array $options = [])
    {
        return self::gca()->pcolormesh($z, $options);
    }

    public static function matshow($z, array $options = [])
    {
        return self::gca()->matshow($z, $options);
    }

    public static function title(string $title): void
    {
        self::gca()->set_title($title);
    }

    public static function xlabel(string $label): void
    {
        self::gca()->set_xlabel($label);
    }

    public static function ylabel(string $label): void
    {
        self::gca()->set_ylabel($label);
    }

    public static function grid(bool $b = true): void
    {
        self::gca()->grid($b);
    }

    public static function legend(bool $show = true): void
    {
        self::gca()->legend($show);
    }

    public static function xlim(float $min, float $max): void
    {
        self::gca()->set_xlim($min, $max);
    }

    public static function ylim(float $min, float $max): void
    {
        self::gca()->set_ylim($min, $max);
    }

    public static function xticks(array $ticks, ?array $labels = null): void
    {
        self::gca()->set_xticks($ticks, $labels);
    }

    public static function yticks(array $ticks, ?array $labels = null): void
    {
        self::gca()->set_yticks($ticks, $labels);
    }

    public static function subplot(int $nrows = 1, int $ncols = 1, int $index = 1): Axes
    {
        if (!self::$currentFigure) {
            self::figure();
        }
        $ax = self::$currentFigure->add_subplot($nrows, $ncols, $index);
        $row = (int)floor(($index - 1) / $ncols);
        $col = ($index - 1) % $ncols;
        $w = 1.0 / $ncols;
        $h = 1.0 / $nrows;
        $pad = 0.08;
        $x = $col * $w + $pad * $w;
        $y = $row * $h + $pad * $h;
        $ax->set_position([$x, $y, $w * (1 - 2 * $pad), $h * (1 - 2 * $pad)]);
        self::$currentAxes = $ax;
        return $ax;
    }

    public static function subplots(int $nrows = 1, int $ncols = 1, array $figsize = [640, 480]): array
    {
        $fig = self::figure($figsize);
        $axes = [];
        $count = $nrows * $ncols;
        for ($i = 1; $i <= $count; $i++) {
            $axes[] = self::subplot($nrows, $ncols, $i);
        }
        return [$fig, $axes];
    }

    public static function tight_layout(): void
    {
        // simple no-op for now
    }

    public static function savefig(string $filename): void
    {
        if (self::$currentFigure) {
            self::$currentFigure->savefig($filename);
        }
    }

    public static function show(): void
    {
        if (self::$currentFigure) {
            $tmp = sys_get_temp_dir() . '/plotphp_show.png';
            self::$currentFigure->savefig($tmp);
            if (PHP_SAPI !== 'cli') {
                header('Content-Type: image/png');
                readfile($tmp);
            }
        }
    }
}
