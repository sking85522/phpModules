<?php

namespace SciPHP;

use SciPHP\LinearAlgebra\QR as LinalgQR;
use SciPHP\LinearAlgebra\SVD as LinalgSVD;
use SciPHP\LinearAlgebra\LU as LinalgLU;
use SciPHP\LinearAlgebra\Solve as LinalgSolve;
use SciPHP\LinearAlgebra\Det as LinalgDet;
use SciPHP\LinearAlgebra\Inv as LinalgInv;
use SciPHP\LinearAlgebra\Norm as LinalgNorm;
use SciPHP\LinearAlgebra\Pinv as LinalgPinv;
use SciPHP\LinearAlgebra\MatrixRank as LinalgMatrixRank;
use SciPHP\LinearAlgebra\Cond as LinalgCond;
use NumPHP\NumPHP as np;

class Linalg
{
    public static function qr($a) { return LinalgQR::qr($a); }
    public static function svd($a) { return LinalgSVD::svd($a); }
    public static function lu($a) { return LinalgLU::lu($a); }
    public static function eig($a) { return np::eig($a); }
    public static function solve($a, $b) { return LinalgSolve::solve($a, $b); }
    public static function det($a) { return LinalgDet::det($a); }
    public static function inv($a) { return LinalgInv::inv($a); }
    public static function norm($a) { return LinalgNorm::norm($a); }
    public static function pinv($a) { return LinalgPinv::pinv($a); }
    public static function matrix_rank($a) { return LinalgMatrixRank::matrix_rank($a); }
    public static function cond($a) { return LinalgCond::cond($a); }
}
