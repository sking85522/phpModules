<?php

namespace PlotPHP\Core;

use PlotPHP\Backends\GDBackend;
use PlotPHP\Core\Canvas;
use PlotPHP\Render\SVGRenderer;

class Figure
{
    private array $figsize;
    private array $axes = [];
    private Canvas $canvas;

    public function __construct(array $figsize)
    {
        $this->figsize = $figsize;
        $this->canvas = new Canvas((int)$figsize[0], (int)$figsize[1]);
    }

    public function add_subplot(int $nrows = 1, int $ncols = 1, int $index = 1): Axes
    {
        $ax = new Axes($this);
        $this->axes[] = $ax;
        return $ax;
    }

    public function savefig(string $filename): void
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            $renderer = new SVGRenderer();
            $renderer->draw($this->axes, $this->figsize);
            $renderer->save($filename);
            return;
        }
        $backend = new GDBackend($this->figsize);
        $backend->draw($this->axes);
        $backend->save($filename);
    }

    public function getCanvas(): Canvas
    {
        return $this->canvas;
    }

    public function getAxes(): array
    {
        return $this->axes;
    }
}
