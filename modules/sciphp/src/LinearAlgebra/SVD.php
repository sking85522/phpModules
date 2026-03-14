<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class SVD
{
    public static function svd($a)
    {
        return np::svd($a);
    }
}
