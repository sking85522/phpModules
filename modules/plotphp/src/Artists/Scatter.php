<?php

namespace PlotPHP\Artists;

use NumPHP\Core\NDArray;

class Scatter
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
        return (string)($this->options['color'] ?? '#ff7f0e');
    }

    public function getSize(): int
    {
        return max(2, (int)($this->options['size'] ?? 6));
    }

    public function getLabel(): ?string
    {
        return $this->options['label'] ?? null;
    }
}
