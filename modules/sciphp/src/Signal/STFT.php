<?php

namespace SciPHP\Signal;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;

class STFT
{
    public static function stft(NDArray $x, int $nperseg = 8, int $noverlap = 4): array
    {
        $data = $x->getData();
        $n = count($data);
        $step = $nperseg - $noverlap;
        if ($step <= 0) $step = 1;
        $segments = [];
        for ($i = 0; $i + $nperseg <= $n; $i += $step) {
            $seg = array_slice($data, $i, $nperseg);
            $segments[] = np::fft(new NDArray($seg))->getData();
        }
        return [new NDArray($segments), new NDArray(range(0, $nperseg - 1))];
    }

    public static function istft(array $Zxx, int $nperseg = 8, int $noverlap = 4): NDArray
    {
        $step = $nperseg - $noverlap;
        if ($step <= 0) $step = 1;
        $out = [];
        $pos = 0;
        foreach ($Zxx as $spec) {
            $time = np::ifft(new NDArray($spec))->getData();
            for ($i = 0; $i < count($time); $i++) {
                $out[$pos + $i] = ($out[$pos + $i] ?? 0) + $time[$i][0];
            }
            $pos += $step;
        }
        ksort($out);
        return new NDArray(array_values($out));
    }
}
