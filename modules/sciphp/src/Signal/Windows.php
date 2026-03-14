<?php

namespace SciPHP\Signal;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;

class Windows
{
    public static function hamming(int $M): NDArray
    {
        return np::hamming($M);
    }

    public static function hann(int $M): NDArray
    {
        return np::hanning($M);
    }

    public static function blackman(int $M): NDArray
    {
        return np::blackman($M);
    }

    public static function kaiser(int $M, float $beta = 14.0): NDArray
    {
        return np::kaiser($M, $beta);
    }
}
