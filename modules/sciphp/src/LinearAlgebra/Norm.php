<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class Norm
{
    public static function norm($a)
    {
        return np::norm($a);
    }
}
