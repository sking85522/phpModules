<?php

namespace PlotPHP\Render;

use PlotPHP\Core\Axes;
use PlotPHP\Style\Theme;

class SVGRenderer
{
    private string $svg = '';

    public function draw(array $axes, array $figsize = [640, 480]): void
    {
        $w = (int)($figsize[0] ?? 640);
        $h = (int)($figsize[1] ?? 480);
        $theme = Theme::current();
        $bg = $theme['background'] ?? '#ffffff';
        $this->svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"$w\" height=\"$h\" viewBox=\"0 0 $w $h\">";
        $this->svg .= "<rect width=\"$w\" height=\"$h\" fill=\"$bg\" />";

        foreach ($axes as $ax) {
            $bbox = $ax->get_position();
            if ($bbox) {
                [$bx, $by, $bw, $bh] = $bbox;
                $left = (int)round($bx * $w + 40);
                $top = (int)round($by * $h + 30);
                $pw = (int)round($bw * $w - 60);
                $ph = (int)round($bh * $h - 50);
            } else {
                $left = 60; $top = 40; $pw = $w - 80; $ph = $h - 90;
            }

            [$xmin, $xmax] = $ax->get_xlim();
            [$ymin, $ymax] = $ax->get_ylim();
            $axis = $theme['axis'] ?? '#222222';
            $this->svg .= "<rect x=\"$left\" y=\"$top\" width=\"$pw\" height=\"$ph\" fill=\"none\" stroke=\"$axis\" stroke-width=\"1\" />";

            foreach ($ax->getLines() as $line) {
                $pts = [];
                $xdata = $line->getXData();
                $ydata = $line->getYData();
                $n = min(count($xdata), count($ydata));
                for ($i = 0; $i < $n; $i++) {
                    $x = $left + ($xdata[$i] - $xmin) / ($xmax - $xmin) * $pw;
                    $y = $top + $ph - ($ydata[$i] - $ymin) / ($ymax - $ymin) * $ph;
                    $pts[] = sprintf('%.2f,%.2f', $x, $y);
                }
                $color = $line->getColor();
                $lw = $line->getLineWidth();
                $this->svg .= "<polyline fill=\"none\" stroke=\"$color\" stroke-width=\"$lw\" points=\"" . implode(' ', $pts) . "\" />";
            }

            foreach ($ax->getScatters() as $sc) {
                $xdata = $sc->getXData();
                $ydata = $sc->getYData();
                $n = min(count($xdata), count($ydata));
                $color = $sc->getColor();
                $r = max(2, (int)($sc->getSize() / 2));
                for ($i = 0; $i < $n; $i++) {
                    $x = $left + ($xdata[$i] - $xmin) / ($xmax - $xmin) * $pw;
                    $y = $top + $ph - ($ydata[$i] - $ymin) / ($ymax - $ymin) * $ph;
                    $this->svg .= "<circle cx=\"$x\" cy=\"$y\" r=\"$r\" fill=\"$color\" />";
                }
            }

            foreach ($ax->getBars() as $bar) {
                $pos = $bar->getPositions();
                $val = $bar->getValues();
                $color = $bar->getColor();
                $n = min(count($pos), count($val));
                for ($i = 0; $i < $n; $i++) {
                    if ($bar->isHorizontal()) {
                        $y = $top + $ph - ($pos[$i] - $ymin) / ($ymax - $ymin) * $ph;
                        $x0 = $left + (0 - $xmin) / ($xmax - $xmin) * $pw;
                        $x1 = $left + ($val[$i] - $xmin) / ($xmax - $xmin) * $pw;
                        $this->svg .= "<rect x=\"" . min($x0, $x1) . "\" y=\"" . ($y - 6) . "\" width=\"" . abs($x1 - $x0) . "\" height=\"12\" fill=\"$color\" />";
                    } else {
                        $x = $left + ($pos[$i] - $xmin) / ($xmax - $xmin) * $pw;
                        $y0 = $top + $ph - (0 - $ymin) / ($ymax - $ymin) * $ph;
                        $y1 = $top + $ph - ($val[$i] - $ymin) / ($ymax - $ymin) * $ph;
                        $this->svg .= "<rect x=\"" . ($x - 6) . "\" y=\"" . min($y0, $y1) . "\" width=\"12\" height=\"" . abs($y1 - $y0) . "\" fill=\"$color\" />";
                    }
                }
            }

            if ($ax->getTitle() !== '') {
                $this->svg .= "<text x=\"" . ($left + $pw / 2) . "\" y=\"" . ($top - 10) . "\" text-anchor=\"middle\" fill=\"" . ($theme['text'] ?? '#111111') . "\">" . htmlspecialchars($ax->getTitle()) . "</text>";
            }
        }

        $this->svg .= "</svg>";
    }

    public function save(string $filename): void
    {
        if ($this->svg === '') return;
        file_put_contents($filename, $this->svg);
    }
}
