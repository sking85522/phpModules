<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class Pinv
{
    public static function pinv($a)
    {
        return np::pinv($a);
    }
}
