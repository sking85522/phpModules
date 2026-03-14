<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class Cond
{
    public static function cond($a)
    {
        return np::cond($a);
    }
}
