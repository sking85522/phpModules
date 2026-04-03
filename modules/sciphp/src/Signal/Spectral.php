<?php

namespace SciPHP\Signal;

use NumPHP\Core\NDArray;
use NumPHP\NumPHP as np;

class Spectral
{
    public static function periodogram(NDArray $x): array
    {
        $fft = np::fft($x)->getData();
        $n = count($fft);
        $psd = [];
        for ($k = 0; $k < $n; $k++) {
            $re = $fft[$k][0] ?? 0.0;
            $im = $fft[$k][1] ?? 0.0;
            $psd[] = ($re * $re + $im * $im) / $n;
        }
        return [new NDArray($psd), new NDArray(range(0, $n - 1))];
    }

    public static function welch(NDArray $x, int $nperseg = 8): array
    {
        $data = $x->getData();
        $n = count($data);
        if ($n === 0) return [new NDArray([]), new NDArray([])];
        $step = (int) floor($nperseg / 2);
        if ($step <= 0) $step = 1;
        $psd_accum = null;
        $count = 0;
        for ($i = 0; $i + $nperseg <= $n; $i += $step) {
            $seg = array_slice($data, $i, $nperseg);
            [$psd, $freq] = self::periodogram(new NDArray($seg));
            if ($psd_accum === null) {
                $psd_accum = $psd->getData();
            } else {
                for ($k = 0; $k < count($psd_accum); $k++) {
                    $psd_accum[$k] += $psd->getData()[$k];
                }
            }
            $count++;
        }
        if ($psd_accum === null) {
            return self::periodogram($x);
        }
        for ($k = 0; $k < count($psd_accum); $k++) {
            $psd_accum[$k] /= $count;
        }
        return [new NDArray($psd_accum), $freq];
    }
}
