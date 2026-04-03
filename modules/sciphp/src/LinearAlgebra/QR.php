<?php

namespace SciPHP\LinearAlgebra;

use NumPHP\NumPHP as np;

class QR
{
    public static function qr($a)
    {
        return np::qr($a);
    }
}
