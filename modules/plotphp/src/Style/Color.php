<?php

namespace PlotPHP\Style;

class Color
{
    public static function palette(): array
    {
        $theme = Theme::current();
        return $theme['palette'] ?? ['#1f77b4'];
    }

    public static function fromPalette(int $i): string
    {
        $pal = self::palette();
        return $pal[$i % count($pal)];
    }

    public static function toRGB(string $color): array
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
}
