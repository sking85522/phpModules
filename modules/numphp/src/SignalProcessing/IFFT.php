<?php

namespace NumPHP\SignalProcessing;

use NumPHP\Core\NDArray;

class IFFT
{
    /**
     * Compute the one-dimensional inverse discrete Fourier Transform.
     */
    public static function ifft(NDArray $a): NDArray
    {
        $data = $a->getData();
        if (!is_array($data)) {
            return new NDArray([$data]);
        }
        $n = count($data);
        if ($n === 0) {
            return new NDArray([]);
        }

        $complex = [];
        $first = $data[0] ?? null;
        if (is_array($first)) {
            foreach ($data as $v) {
                $complex[] = [(float)($v[0] ?? 0.0), (float)($v[1] ?? 0.0)];
            }
        } else {
            foreach ($data as $v) {
                $complex[] = [(float)$v, 0.0];
            }
        }

        $out = [];
        $twoPi = 2 * M_PI;
        for ($t = 0; $t < $n; $t++) {
            $real = 0.0;
            $imag = 0.0;
            for ($k = 0; $k < $n; $k++) {
                $angle = $twoPi * $k * $t / $n;
                $c = cos($angle);
                $s = sin($angle);
                $ar = $complex[$k][0];
                $ai = $complex[$k][1];
                $real += $ar * $c - $ai * $s;
                $imag += $ar * $s + $ai * $c;
            }
            $out[] = [$real / $n, $imag / $n];
        }
        return new NDArray($out);
    }
}
