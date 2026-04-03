<?php

namespace PlotPHP\Backends;

use PlotPHP\Core\Axes;

class GDBackend
{
    private int $width;
    private int $height;
    private $im = null;
    private array $colors = [];

    public function __construct(array $figsize = [640, 480])
    {
        $this->width = (int)($figsize[0] ?? 640);
        $this->height = (int)($figsize[1] ?? 480);
    }

    public function draw(array $axes): void
    {
        $this->im = imagecreatetruecolor($this->width, $this->height);
        $white = $this->allocColor('#ffffff');
        imagefill($this->im, 0, 0, $white);

        if (empty($axes)) return;
        foreach ($axes as $ax) {
            $bbox = $ax->get_position();
            if ($bbox) {
                [$bx, $by, $bw, $bh] = $bbox;
                $marginLeft = (int)round($bx * $this->width + 40);
                $marginTop = (int)round($by * $this->height + 30);
                $plotW = (int)round($bw * $this->width - 60);
                $plotH = (int)round($bh * $this->height - 50);
            } else {
                $marginLeft = 60;
                $marginRight = 20;
                $marginTop = 40;
                $marginBottom = 50;
                $plotW = $this->width - $marginLeft - $marginRight;
                $plotH = $this->height - $marginTop - $marginBottom;
            }

            [$xmin, $xmax, $ymin, $ymax] = $this->dataBounds($ax);
            if ($xmin == $xmax) { $xmin -= 1; $xmax += 1; }
            if ($ymin == $ymax) { $ymin -= 1; $ymax += 1; }

            $axisColor = $this->allocColor('#222222');
            imagerectangle($this->im, $marginLeft, $marginTop, $marginLeft + $plotW, $marginTop + $plotH, $axisColor);

            if ($ax->hasGrid()) {
                $gridColor = $this->allocColor('#e0e0e0');
                for ($i = 1; $i < 5; $i++) {
                    $x = $marginLeft + (int)($plotW * $i / 5);
                    $y = $marginTop + (int)($plotH * $i / 5);
                    imageline($this->im, $x, $marginTop, $x, $marginTop + $plotH, $gridColor);
                    imageline($this->im, $marginLeft, $y, $marginLeft + $plotW, $y, $gridColor);
                }
            }

            foreach ($ax->getImages() as $img) {
                $this->drawImage($img->getData(), $marginLeft, $marginTop, $plotW, $plotH);
            }

            foreach ($ax->getBars() as $bar) {
                $this->drawBars($bar, $xmin, $xmax, $ymin, $ymax, $marginLeft, $marginTop, $plotW, $plotH);
            }

            foreach ($ax->getScatters() as $sc) {
                $this->drawScatter($sc, $xmin, $xmax, $ymin, $ymax, $marginLeft, $marginTop, $plotW, $plotH);
            }

            foreach ($ax->getLines() as $line) {
                $xdata = $line->getXData();
                $ydata = $line->getYData();
                $n = min(count($xdata), count($ydata));
                if ($n < 2) continue;
                $color = $this->allocColor($line->getColor());
                $lw = $line->getLineWidth();
                for ($i = 1; $i < $n; $i++) {
                    $x1 = $this->mapX($xdata[$i - 1], $xmin, $xmax, $marginLeft, $plotW);
                    $y1 = $this->mapY($ydata[$i - 1], $ymin, $ymax, $marginTop, $plotH);
                    $x2 = $this->mapX($xdata[$i], $xmin, $xmax, $marginLeft, $plotW);
                    $y2 = $this->mapY($ydata[$i], $ymin, $ymax, $marginTop, $plotH);
                    for ($w = 0; $w < $lw; $w++) {
                        imageline($this->im, $x1, $y1 - $w, $x2, $y2 - $w, $color);
                    }
                }
            }

            foreach ($ax->getPies() as $pie) {
                $this->drawPie($pie->getValues(), $pie->getColors(), $marginLeft, $marginTop, $plotW, $plotH);
            }

            $this->drawTicks($ax, $marginLeft, $marginTop, $plotW, $plotH, $xmin, $xmax, $ymin, $ymax);
            $this->drawLabels($ax, $marginLeft, $marginTop, $plotW, $plotH);
            if ($ax->hasLegend()) {
                $this->drawLegend($ax, $marginLeft + $plotW - 10, $marginTop + 10);
            }
        }
    }

    public function save(string $filename): void
    {
        if (!$this->im) return;
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($ext === 'jpg' || $ext === 'jpeg') {
            imagejpeg($this->im, $filename);
        } else {
            imagepng($this->im, $filename);
        }
        imagedestroy($this->im);
    }

    private function allocColor(string $color)
    {
        $key = strtolower($color);
        if (isset($this->colors[$key])) return $this->colors[$key];
        $rgb = $this->parseColor($color);
        $this->colors[$key] = imagecolorallocate($this->im, $rgb[0], $rgb[1], $rgb[2]);
        return $this->colors[$key];
    }

    private function parseColor(string $color): array
    {
        $named = [
            'black' => [0, 0, 0],
            'white' => [255, 255, 255],
            'red' => [220, 20, 60],
            'green' => [0, 128, 0],
            'blue' => [31, 119, 180],
            'gray' => [128, 128, 128],
        ];
        $c = strtolower(trim($color));
        if (isset($named[$c])) return $named[$c];
        if (preg_match('/^#?([0-9a-f]{6})$/i', $c, $m)) {
            $hex = $m[1];
            return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
        }
        return $named['blue'];
    }

    private function dataBounds(Axes $ax): array
    {
        [$xmin, $xmax] = $ax->get_xlim();
        [$ymin, $ymax] = $ax->get_ylim();
        return [$xmin, $xmax, $ymin, $ymax];
    }

    private function mapX($x, $xmin, $xmax, $left, $width): int
    {
        return (int)round($left + ($x - $xmin) / ($xmax - $xmin) * $width);
    }

    private function mapY($y, $ymin, $ymax, $top, $height): int
    {
        return (int)round($top + $height - ($y - $ymin) / ($ymax - $ymin) * $height);
    }

    private function drawLabels(Axes $ax, int $left, int $top, int $width, int $height): void
    {
        $black = $this->allocColor('black');
        if ($ax->getTitle() !== '') {
            imagestring($this->im, 5, (int)($this->width / 2 - strlen($ax->getTitle()) * 3), 8, $ax->getTitle(), $black);
        }
        if ($ax->getXLabel() !== '') {
            imagestring($this->im, 4, (int)($left + $width / 2 - strlen($ax->getXLabel()) * 3), $top + $height + 10, $ax->getXLabel(), $black);
        }
        if ($ax->getYLabel() !== '') {
            imagestringup($this->im, 4, 10, (int)($top + $height / 2 + strlen($ax->getYLabel()) * 3), $ax->getYLabel(), $black);
        }
    }

    private function drawTicks(Axes $ax, int $left, int $top, int $width, int $height, float $xmin, float $xmax, float $ymin, float $ymax): void
    {
        $black = $this->allocColor('black');
        $xticks = $ax->get_xticks();
        $xlabels = $ax->get_xtick_labels();
        foreach ($xticks as $i => $t) {
            $x = $this->mapX($t, $xmin, $xmax, $left, $width);
            imageline($this->im, $x, $top + $height, $x, $top + $height + 4, $black);
            $label = $xlabels[$i] ?? sprintf('%.2f', $t);
            imagestring($this->im, 2, $x - 10, $top + $height + 6, $label, $black);
        }
        $yticks = $ax->get_yticks();
        $ylabels = $ax->get_ytick_labels();
        foreach ($yticks as $i => $t) {
            $y = $this->mapY($t, $ymin, $ymax, $top, $height);
            imageline($this->im, $left - 4, $y, $left, $y, $black);
            $label = $ylabels[$i] ?? sprintf('%.2f', $t);
            imagestring($this->im, 2, $left - 40, $y - 6, $label, $black);
        }
    }

    private function drawScatter($sc, float $xmin, float $xmax, float $ymin, float $ymax, int $left, int $top, int $width, int $height): void
    {
        $xdata = $sc->getXData();
        $ydata = $sc->getYData();
        $n = min(count($xdata), count($ydata));
        $color = $this->allocColor($sc->getColor());
        $size = $sc->getSize();
        for ($i = 0; $i < $n; $i++) {
            $x = $this->mapX($xdata[$i], $xmin, $xmax, $left, $width);
            $y = $this->mapY($ydata[$i], $ymin, $ymax, $top, $height);
            imagefilledellipse($this->im, $x, $y, $size, $size, $color);
        }
    }

    private function drawBars($bar, float $xmin, float $xmax, float $ymin, float $ymax, int $left, int $top, int $width, int $height): void
    {
        $pos = $bar->getPositions();
        $val = $bar->getValues();
        $color = $this->allocColor($bar->getColor());
        $w = $bar->getWidth();
        $n = min(count($pos), count($val));
        for ($i = 0; $i < $n; $i++) {
            if ($bar->isHorizontal()) {
                $y = $this->mapY($pos[$i], $ymin, $ymax, $top, $height);
                $x0 = $this->mapX(0, $xmin, $xmax, $left, $width);
                $x1 = $this->mapX($val[$i], $xmin, $xmax, $left, $width);
                imagefilledrectangle($this->im, min($x0, $x1), $y - 6, max($x0, $x1), $y + 6, $color);
            } else {
                $x = $this->mapX($pos[$i], $xmin, $xmax, $left, $width);
                $y0 = $this->mapY(0, $ymin, $ymax, $top, $height);
                $y1 = $this->mapY($val[$i], $ymin, $ymax, $top, $height);
                imagefilledrectangle($this->im, $x - 6, min($y0, $y1), $x + 6, max($y0, $y1), $color);
            }
        }
    }

    private function drawImage(array $data, int $left, int $top, int $width, int $height): void
    {
        $h = count($data);
        $w = $h > 0 && is_array($data[0]) ? count($data[0]) : 0;
        if ($h === 0 || $w === 0) return;
        for ($i = 0; $i < $h; $i++) {
            for ($j = 0; $j < $w; $j++) {
                $v = $data[$i][$j];
                $c = (int)max(0, min(255, $v));
                $col = imagecolorallocate($this->im, $c, $c, $c);
                $x = $left + (int)round($j / ($w - 1) * $width);
                $y = $top + (int)round($i / ($h - 1) * $height);
                imagesetpixel($this->im, $x, $y, $col);
            }
        }
    }

    private function drawPie(array $values, array $colors, int $left, int $top, int $width, int $height): void
    {
        $sum = array_sum($values);
        if ($sum == 0) return;
        $cx = $left + (int)($width / 2);
        $cy = $top + (int)($height / 2);
        $r = (int)(min($width, $height) / 3);
        $start = 0.0;
        $palette = $colors;
        $fallback = ['#1f77b4','#ff7f0e','#2ca02c','#d62728','#9467bd','#8c564b'];
        foreach ($values as $i => $v) {
            $angle = 360.0 * ($v / $sum);
            $col = $this->allocColor($palette[$i] ?? $fallback[$i % count($fallback)]);
            imagefilledarc($this->im, $cx, $cy, $r * 2, $r * 2, $start, $start + $angle, $col, IMG_ARC_PIE);
            $start += $angle;
        }
    }

    private function drawLegend(Axes $ax, int $x, int $y): void
    {
        $black = $this->allocColor('black');
        $items = [];
        foreach ($ax->getLines() as $line) {
            $label = $line->getColor();
            $items[] = [$line->getColor(), $line->getLineWidth(), $label];
        }
        foreach ($ax->getScatters() as $sc) {
            $label = $sc->getLabel() ?? 'scatter';
            $items[] = [$sc->getColor(), 1, $label];
        }
        if (empty($items)) return;
        $boxW = 120;
        $boxH = 14 * count($items) + 6;
        $bg = $this->allocColor('#ffffff');
        imagefilledrectangle($this->im, $x - $boxW, $y, $x, $y + $boxH, $bg);
        imagerectangle($this->im, $x - $boxW, $y, $x, $y + $boxH, $black);
        $yy = $y + 4;
        foreach ($items as $it) {
            [$col, $lw, $label] = $it;
            $c = $this->allocColor($col);
            imageline($this->im, $x - $boxW + 6, $yy + 6, $x - $boxW + 26, $yy + 6, $c);
            imagestring($this->im, 2, $x - $boxW + 30, $yy + 2, (string)$label, $black);
            $yy += 14;
        }
    }
}
