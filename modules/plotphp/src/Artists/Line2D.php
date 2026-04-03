<?php

namespace PlotPHP\Artists;

use NumPHP\Core\NDArray;

class Line2D
{
    private NDArray $x;
    private NDArray $y;
    private array $options;

    public function __construct(NDArray $x, NDArray $y, array $options = [])
    {
        $this->x = $x;
        $this->y = $y;
        $this->options = $options;
    }

    public function getXData(): array
    {
        return $this->x->getData();
    }

    public function getYData(): array
    {
        return $this->y->getData();
    }

    public function getColor(): string
    {
        return (string)($this->options['color'] ?? '#1f77b4');
    }

    public function getLineWidth(): int
    {
        $lw = (int)($this->options['linewidth'] ?? 2);
        return max(1, $lw);
    }

    public function getLabel(): ?string
    {
        return $this->options['label'] ?? null;
    }
}
