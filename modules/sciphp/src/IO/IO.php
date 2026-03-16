<?php

namespace SciPHP;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;

class IO
{
    private static function to_array($x): array
    {
        if ($x instanceof NDArray) return $x->getData();
        return (array)$x;
    }

    private static function write_matrix_market(string $filename, array $data): bool
    {
        $rows = count($data);
        $cols = $rows > 0 && is_array($data[0]) ? count($data[0]) : 0;
        $fh = fopen($filename, 'w');
        if ($fh === false) return false;
        fwrite($fh, "%%MatrixMarket matrix array real general\n");
        fwrite($fh, $rows . " " . $cols . "\n");
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                fwrite($fh, (string)$data[$i][$j] . "\n");
            }
        }
        fclose($fh);
        return true;
    }

    private static function read_matrix_market(string $filename): array
    {
        $lines = @file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) return [];
        $i = 0;
        $header = '';
        while ($i < count($lines)) {
            $line = trim($lines[$i]);
            $i++;
            if ($line === '' || str_starts_with($line, '%')) continue;
            $header = $line;
            break;
        }
        if ($header === '') return [];
        $parts = preg_split('/\s+/', $header);
        if (count($parts) < 2) return [];
        $rows = (int)$parts[0];
        $cols = (int)$parts[1];
        $data = array_fill(0, $rows, array_fill(0, $cols, 0.0));
        $r = 0; $c = 0;
        while ($i < count($lines) && $r < $rows) {
            $line = trim($lines[$i]);
            $i++;
            if ($line === '' || str_starts_with($line, '%')) continue;
            $data[$r][$c] = (float)$line;
            $c++;
            if ($c >= $cols) { $c = 0; $r++; }
        }
        return $data;
    }

    public static function hb_read(...$args)
    {
        return self::mmread(...$args);
    }

    public static function hb_write(...$args)
    {
        return self::mmwrite(...$args);
    }

    public static function loadmat(...$args)
    {
        $filename = $args[0] ?? '';
        $content = @file_get_contents($filename);
        if ($content === false) return [];
        $data = json_decode($content, true);
        return is_array($data) ? $data : [];
    }

    public static function mminfo(...$args)
    {
        $filename = $args[0] ?? '';
        $lines = @file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) return [];
        $i = 0;
        $header = '';
        while ($i < count($lines)) {
            $line = trim($lines[$i]);
            $i++;
            if ($line === '' || str_starts_with($line, '%')) continue;
            $header = $line;
            break;
        }
        if ($header === '') return [];
        $parts = preg_split('/\s+/', $header);
        return [
            'rows' => (int)($parts[0] ?? 0),
            'cols' => (int)($parts[1] ?? 0),
            'entries' => (int)($parts[0] ?? 0) * (int)($parts[1] ?? 0),
            'format' => 'array',
            'field' => 'real',
            'symmetry' => 'general',
        ];
    }

    public static function mmread(...$args)
    {
        $filename = $args[0] ?? '';
        $data = self::read_matrix_market($filename);
        return np::array($data);
    }

    public static function mmwrite(...$args)
    {
        $filename = $args[0] ?? '';
        $data = self::to_array($args[1] ?? []);
        return self::write_matrix_market($filename, $data);
    }

    public static function readsav(...$args)
    {
        return self::loadmat(...$args);
    }

    public static function savemat(...$args)
    {
        $filename = $args[0] ?? '';
        $dict = $args[1] ?? [];
        $json = json_encode($dict);
        if ($json === false) return false;
        return file_put_contents($filename, $json) !== false;
    }

    public static function whosmat(...$args)
    {
        $data = self::loadmat(...$args);
        return array_keys($data);
    }
}
