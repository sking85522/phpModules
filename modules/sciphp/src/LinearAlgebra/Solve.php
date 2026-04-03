<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class Solve
{
    public static function solve($a, $b)
    {
        return np::solve($a, $b);
    }
}
