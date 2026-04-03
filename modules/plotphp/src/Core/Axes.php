<?php

namespace PlotPHP\Core;

use NumPHP\Core\NDArray;
use NumPHP\NumPHP as np;
use SciPHP\Stats as spStats;
use PlotPHP\Artists\Line2D;
use PlotPHP\Artists\Scatter;
use PlotPHP\Artists\Bar;
use PlotPHP\Artists\Image;
use PlotPHP\Artists\Pie;
use PlotPHP\Style\Color;

class Axes
{
    private Figure $figure;
    private array $lines = [];
    private array $scatters = [];
    private array $bars = [];
    private array $images = [];
    private array $pies = [];
    private string $title = "";
    private string $xlabel = "";
    private string $ylabel = "";
    private bool $grid = false;
    private ?array $xlim = null;
    private ?array $ylim = null;
    private bool $autoscale = true;
    private ?array $xticks = null;
    private ?array $yticks = null;
    private ?array $xtickLabels = null;
    private ?array $ytickLabels = null;
    private bool $showLegend = false;
    private ?array $position = null; // [x, y, w, h] in normalized coords
    private int $colorIndex = 0;

    public function __construct(Figure $figure)
    {
        $this->figure = $figure;
    }

    public function plot($x, $y, array $options = []): Line2D
    {
        $xarr = ($x instanceof NDArray) ? $x : np::array($x);
        $yarr = ($y instanceof NDArray) ? $y : np::array($y);
        if (!isset($options['color'])) {
            $options['color'] = Color::fromPalette($this->colorIndex++);
        }
        $line = new Line2D($xarr, $yarr, $options);
        $this->lines[] = $line;
        if ($this->autoscale) {
            $this->relim();
        }
        return $line;
    }

    public function scatter($x, $y, array $options = []): Scatter
    {
        $xarr = ($x instanceof NDArray) ? $x : np::array($x);
        $yarr = ($y instanceof NDArray) ? $y : np::array($y);
        if (!isset($options['color'])) {
            $options['color'] = Color::fromPalette($this->colorIndex++);
        }
        $scatter = new Scatter($xarr, $yarr, $options);
        $this->scatters[] = $scatter;
        if ($this->autoscale) {
            $this->relim();
        }
        return $scatter;
    }

    public function bar($x, $height, array $options = []): Bar
    {
        $xarr = ($x instanceof NDArray) ? $x : np::array($x);
        $yarr = ($height instanceof NDArray) ? $height : np::array($height);
        if (!isset($options['color'])) {
            $options['color'] = Color::fromPalette($this->colorIndex++);
        }
        $bar = new Bar($xarr, $yarr, $options, false);
        $this->bars[] = $bar;
        if ($this->autoscale) {
            $this->relim();
        }
        return $bar;
    }

    public function barh($y, $width, array $options = []): Bar
    {
        $yarr = ($y instanceof NDArray) ? $y : np::array($y);
        $xarr = ($width instanceof NDArray) ? $width : np::array($width);
        if (!isset($options['color'])) {
            $options['color'] = Color::fromPalette($this->colorIndex++);
        }
        $bar = new Bar($yarr, $xarr, $options, true);
        $this->bars[] = $bar;
        if ($this->autoscale) {
            $this->relim();
        }
        return $bar;
    }

    public function hist($x, int $bins = 10, array $options = []): Bar
    {
        $arr = ($x instanceof NDArray) ? $x->getData() : (array)$x;
        $desc = spStats::describe($arr);
        $min = $desc['minmax'][0] ?? 0.0;
        $max = $desc['minmax'][1] ?? 1.0;
        if ($min == $max) { $min -= 1; $max += 1; }
        $step = ($max - $min) / max(1, $bins);
        $edges = [];
        for ($i = 0; $i <= $bins; $i++) $edges[] = $min + $i * $step;
        $counts = array_fill(0, $bins, 0);
        foreach ($arr as $v) {
            $idx = (int)floor(($v - $min) / $step);
            if ($idx < 0) $idx = 0;
            if ($idx >= $bins) $idx = $bins - 1;
            $counts[$idx] += 1;
        }
        $centers = [];
        for ($i = 0; $i < $bins; $i++) {
            $centers[] = 0.5 * ($edges[$i] + $edges[$i + 1]);
        }
        return $this->bar(np::array($centers), np::array($counts), $options);
    }

    public function pie($x, array $options = []): Pie
    {
        $arr = ($x instanceof NDArray) ? $x->getData() : (array)$x;
        $pie = new Pie($arr, $options);
        $this->pies[] = $pie;
        return $pie;
    }

    public function imshow($img, array $options = []): Image
    {
        $arr = ($img instanceof NDArray) ? $img->getData() : (array)$img;
        $im = new Image($arr, $options);
        $this->images[] = $im;
        return $im;
    }

    public function matshow($mat, array $options = []): Image
    {
        return $this->imshow($mat, $options);
    }

    public function contour($z, array $options = []): array
    {
        return ['type' => 'contour', 'z' => $z, 'options' => $options];
    }

    public function contourf($z, array $options = []): array
    {
        return ['type' => 'contourf', 'z' => $z, 'options' => $options];
    }

    public function pcolormesh($z, array $options = []): Image
    {
        return $this->imshow($z, $options);
    }

    public function set_title(string $title): void
    {
        $this->title = $title;
    }

    public function set_xlabel(string $label): void
    {
        $this->xlabel = $label;
    }

    public function set_ylabel(string $label): void
    {
        $this->ylabel = $label;
    }

    public function grid(bool $b = true): void
    {
        $this->grid = $b;
    }

    public function set_xlim(float $min, float $max): void
    {
        $this->xlim = [$min, $max];
        $this->autoscale = false;
    }

    public function set_ylim(float $min, float $max): void
    {
        $this->ylim = [$min, $max];
        $this->autoscale = false;
    }

    public function get_xlim(): array
    {
        if ($this->xlim === null) $this->relim();
        return $this->xlim ?? [0.0, 1.0];
    }

    public function get_ylim(): array
    {
        if ($this->ylim === null) $this->relim();
        return $this->ylim ?? [0.0, 1.0];
    }

    public function autoscale(bool $b = true): void
    {
        $this->autoscale = $b;
        if ($b) $this->relim();
    }

    public function relim(): void
    {
        $xmin = INF; $xmax = -INF; $ymin = INF; $ymax = -INF;
        foreach ($this->lines as $line) {
            $x = $line->getXData();
            $y = $line->getYData();
            $dx = spStats::describe($x);
            $dy = spStats::describe($y);
            if (!empty($dx)) { $xmin = min($xmin, $dx['minmax'][0]); $xmax = max($xmax, $dx['minmax'][1]); }
            if (!empty($dy)) { $ymin = min($ymin, $dy['minmax'][0]); $ymax = max($ymax, $dy['minmax'][1]); }
        }
        foreach ($this->scatters as $sc) {
            $x = $sc->getXData();
            $y = $sc->getYData();
            $dx = spStats::describe($x);
            $dy = spStats::describe($y);
            if (!empty($dx)) { $xmin = min($xmin, $dx['minmax'][0]); $xmax = max($xmax, $dx['minmax'][1]); }
            if (!empty($dy)) { $ymin = min($ymin, $dy['minmax'][0]); $ymax = max($ymax, $dy['minmax'][1]); }
        }
        foreach ($this->bars as $bar) {
            [$bxmin, $bxmax, $bymin, $bymax] = $bar->getBounds();
            $xmin = min($xmin, $bxmin);
            $xmax = max($xmax, $bxmax);
            $ymin = min($ymin, $bymin);
            $ymax = max($ymax, $bymax);
        }
        if ($xmin === INF) { $xmin = 0.0; $xmax = 1.0; }
        if ($ymin === INF) { $ymin = 0.0; $ymax = 1.0; }
        if ($xmin == $xmax) { $xmin -= 1.0; $xmax += 1.0; }
        if ($ymin == $ymax) { $ymin -= 1.0; $ymax += 1.0; }
        $this->xlim = [$xmin, $xmax];
        $this->ylim = [$ymin, $ymax];
    }

    public function get_xticks(int $n = 5): array
    {
        if ($this->xticks !== null) return $this->xticks;
        [$min, $max] = $this->get_xlim();
        if ($n <= 1) return [$min];
        $step = ($max - $min) / ($n - 1);
        $ticks = [];
        for ($i = 0; $i < $n; $i++) $ticks[] = $min + $i * $step;
        return $ticks;
    }

    public function get_yticks(int $n = 5): array
    {
        if ($this->yticks !== null) return $this->yticks;
        [$min, $max] = $this->get_ylim();
        if ($n <= 1) return [$min];
        $step = ($max - $min) / ($n - 1);
        $ticks = [];
        for ($i = 0; $i < $n; $i++) $ticks[] = $min + $i * $step;
        return $ticks;
    }

    public function set_xticks(array $ticks, ?array $labels = null): void
    {
        $this->xticks = $ticks;
        $this->xtickLabels = $labels;
    }

    public function set_yticks(array $ticks, ?array $labels = null): void
    {
        $this->yticks = $ticks;
        $this->ytickLabels = $labels;
    }

    public function get_xtick_labels(): ?array
    {
        return $this->xtickLabels;
    }

    public function get_ytick_labels(): ?array
    {
        return $this->ytickLabels;
    }

    public function legend(bool $show = true): void
    {
        $this->showLegend = $show;
    }

    public function hasLegend(): bool
    {
        return $this->showLegend;
    }

    public function set_position(array $bbox): void
    {
        $this->position = $bbox;
    }

    public function get_position(): ?array
    {
        return $this->position;
    }

    public function getLines(): array
    {
        return $this->lines;
    }

    public function getScatters(): array
    {
        return $this->scatters;
    }

    public function getBars(): array
    {
        return $this->bars;
    }

    public function getImages(): array
    {
        return $this->images;
    }

    public function getPies(): array
    {
        return $this->pies;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getXLabel(): string
    {
        return $this->xlabel;
    }

    public function getYLabel(): string
    {
        return $this->ylabel;
    }

    public function hasGrid(): bool
    {
        return $this->grid;
    }
}
