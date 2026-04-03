<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class Inv
{
    public static function inv($a)
    {
        return np::inv($a);
    }
}
