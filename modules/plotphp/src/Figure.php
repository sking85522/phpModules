<?php

namespace PlotPHP;

use PlotPHP\Backends\GDBackend;

class Figure
{
    private array $figsize;
    private array $axes = [];

    public function __construct(array $figsize)
    {
        $this->figsize = $figsize;
    }

    /**
     * Add a subplot to the figure.
     * Currently simplified to just create an Axes object, ignoring grid logic for MVP.
     */
    public function add_subplot(int $nrows = 1, int $ncols = 1, int $index = 1): Axes
    {
        $ax = new Axes($this);
        $this->axes[] = $ax;
        return $ax;
    }

    /**
     * Render and save the figure using the backend.
     */
    public function savefig(string $filename): void
    {
        $backend = new GDBackend($this->figsize);
        $backend->draw($this->axes);
        $backend->save($filename);
    }

    public function getAxes(): array
    {
        return $this->axes;
    }
}