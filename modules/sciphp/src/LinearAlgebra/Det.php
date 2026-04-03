<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class Det
{
    public static function det($a)
    {
        return np::det($a);
    }
}
