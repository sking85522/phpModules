<?php

namespace PlotPHP\Core;

class Canvas
{
    private int $width;
    private int $height;
    private int $marginLeft = 60;
    private int $marginRight = 20;
    private int $marginTop = 40;
    private int $marginBottom = 50;

    public function __construct(int $width, int $height)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function getHeight(): int
    {
        return $this->height;
    }

    public function getPlotWidth(): int
    {
        return $this->width - $this->marginLeft - $this->marginRight;
    }

    public function getPlotHeight(): int
    {
        return $this->height - $this->marginTop - $this->marginBottom;
    }

    public function getMargins(): array
    {
        return [$this->marginLeft, $this->marginRight, $this->marginTop, $this->marginBottom];
    }

    public function setMargins(int $left, int $right, int $top, int $bottom): void
    {
        $this->marginLeft = max(0, $left);
        $this->marginRight = max(0, $right);
        $this->marginTop = max(0, $top);
        $this->marginBottom = max(0, $bottom);
    }
}
