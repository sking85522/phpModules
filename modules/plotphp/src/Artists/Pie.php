<?php

namespace PlotPHP\Artists;

class Pie
{
    private array $values;
    private array $options;

    public function __construct(array $values, array $options = [])
    {
        $this->values = $values;
        $this->options = $options;
    }

    public function getValues(): array
    {
        return $this->values;
    }

    public function getColors(): array
    {
        return $this->options['colors'] ?? [];
    }
}
