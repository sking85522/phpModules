<?php

namespace PlotPHP\Style;

class Theme
{
    private static array $current = [
        'background' => '#ffffff',
        'axis' => '#222222',
        'grid' => '#e0e0e0',
        'text' => '#111111',
        'palette' => ['#1f77b4','#ff7f0e','#2ca02c','#d62728','#9467bd','#8c564b'],
        'line_width' => 2,
        'font_size' => 10,
    ];

    public static function current(): array
    {
        return self::$current;
    }

    public static function set(array $theme): void
    {
        self::$current = array_merge(self::$current, $theme);
    }

    public static function use(string $name): void
    {
        if ($name === 'dark') {
            self::set([
                'background' => '#111111',
                'axis' => '#e6e6e6',
                'grid' => '#333333',
                'text' => '#e6e6e6',
            ]);
        } else {
            self::set([
                'background' => '#ffffff',
                'axis' => '#222222',
                'grid' => '#e0e0e0',
                'text' => '#111111',
            ]);
        }
    }
}
