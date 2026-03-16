<?php

namespace PlotPHP;

use NumPHP\Core\NDArray;
use PlotPHP\Artists\Line2D;

class Axes
{
    private Figure $figure;
    private array $lines = [];
    private string $title = "";
    private string $xlabel = "";
    private string $ylabel = "";
    private bool $grid = false;

    public function __construct(Figure $figure)
    {
        $this->figure = $figure;
    }

    /**
     * Plot lines.
     */
    public function plot(NDArray $x, NDArray $y, array $options = []): Line2D
    {
        $line = new Line2D($x, $y, $options);
        $this->lines[] = $line;
        return $line;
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

    public function grid(bool $b): void
    {
        $this->grid = $b;
    }

    public function getLines(): array
    {
        return $this->lines;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function hasGrid(): bool
    {
        return $this->grid;
    }
}