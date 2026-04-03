<?php

namespace PlotPHP\Artists;

class Image
{
    private array $data;
    private array $options;

    public function __construct(array $data, array $options = [])
    {
        $this->data = $data;
        $this->options = $options;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getCmap(): string
    {
        return (string)($this->options['cmap'] ?? 'gray');
    }
}
