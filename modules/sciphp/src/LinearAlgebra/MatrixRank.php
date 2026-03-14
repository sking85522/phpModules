<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class MatrixRank
{
    public static function matrix_rank($a)
    {
        return np::matrix_rank($a);
    }
}
