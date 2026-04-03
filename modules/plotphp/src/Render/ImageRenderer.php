<?php

namespace PlotPHP\Render;

use PlotPHP\Backends\GDBackend;

class ImageRenderer
{
    public function render(array $axes, array $figsize, string $filename): void
    {
        $backend = new GDBackend($figsize);
        $backend->draw($axes);
        $backend->save($filename);
    }
}
