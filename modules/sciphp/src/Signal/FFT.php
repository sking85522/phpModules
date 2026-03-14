<?php

namespace SciPHP\Signal;

use NumPHP\NumPHP as np;

class FFT
{
    public static function fft($a)
    {
        return np::fft($a);
    }

    public static function ifft($a)
    {
        return np::ifft($a);
    }

    public static function fftshift($a)
    {
        return np::fftshift($a);
    }
}
