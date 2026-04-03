<?php

namespace SciPHP\Signal;

use NumPHP\NumPHP as np;

class Convolve
{
    public static function convolve($a, $b)
    {
        return np::convolve($a, $b);
    }

    public static function correlate($a, $b)
    {
        return np::correlate($a, $b);
    }
}
