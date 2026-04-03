<?php

namespace PlotPHP\Artists;

use NumPHP\Core\NDArray;

class Bar
{
    private NDArray $pos;
    private NDArray $val;
    private array $options;
    private bool $horizontal;

    public function __construct(NDArray $pos, NDArray $val, array $options = [], bool $horizontal = false)
    {
        $this->pos = $pos;
        $this->val = $val;
        $this->options = $options;
        $this->horizontal = $horizontal;
    }

    public function getPositions(): array
    {
        return $this->pos->getData();
    }

    public function getValues(): array
    {
        return $this->val->getData();
    }

    public function isHorizontal(): bool
    {
        return $this->horizontal;
    }

    public function getColor(): string
    {
        return (string)($this->options['color'] ?? '#2ca02c');
    }

    public function getWidth(): float
    {
        return (float)($this->options['width'] ?? 0.8);
    }

    public function getLabel(): ?string
    {
        return $this->options['label'] ?? null;
    }

    public function getBounds(): array
    {
        $pos = $this->getPositions();
        $val = $this->getValues();
        if (empty($pos) || empty($val)) return [0, 1, 0, 1];
        $minp = min($pos); $maxp = max($pos);
        $minv = min(0.0, min($val)); $maxv = max($val);
        if ($this->horizontal) {
            return [$minv, $maxv, $minp, $maxp];
        }
        return [$minp, $maxp, $minv, $maxv];
    }
}
