<?php

namespace SciPHP;

use NumPHP\NumPHP as np;
use SciPHP\Signal\FFT as SignalFFT;
use SciPHP\Signal\Convolve as SignalConvolve;
use SciPHP\Signal\Filter as SignalFilter;
use SciPHP\Signal\Windows as SignalWindows;
use SciPHP\Signal\Resample as SignalResample;
use SciPHP\Signal\Spectral as SignalSpectral;
use SciPHP\Signal\STFT as SignalSTFT;
use SciPHP\Signal\Peaks as SignalPeaks;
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
use SciPHP\Statistics\NormalDist;
use SciPHP\Statistics\BinomialDist;
use SciPHP\Statistics\PoissonDist;
use SciPHP\Statistics\HypothesisTest;
use SciPHP\Statistics\Regression;
use SciPHP\Optimization\Minimize;
use SciPHP\Optimization\GradientDescent;
use SciPHP\Optimization\Newton;
use SciPHP\Optimization\CurveFit;
use SciPHP\Optimization\Root;
use SciPHP\Optimization\LeastSquares;

class SciPHP
{
    // Signal processing
    public static function fft($a)
    {
        return SignalFFT::fft($a);
    }

    public static function ifft($a)
    {
        return SignalFFT::ifft($a);
    }

    public static function fftshift($a)
    {
        return SignalFFT::fftshift($a);
    }

    public static function convolve($a, $b)
    {
        return SignalConvolve::convolve($a, $b);
    }

    public static function correlate($a, $b)
    {
        return SignalConvolve::correlate($a, $b);
    }

    public static function moving_average($x, int $window = 3)
    {
        return SignalFilter::moving_average($x, $window);
    }

    public static function lowpass($x, float $alpha = 0.2)
    {
        return SignalFilter::lowpass($x, $alpha);
    }

    public static function filtfilt($x, float $alpha = 0.2)
    {
        return SignalFilter::filtfilt($x, $alpha);
    }

    public static function hamming(int $M)
    {
        return SignalWindows::hamming($M);
    }

    public static function hann(int $M)
    {
        return SignalWindows::hann($M);
    }

    public static function blackman(int $M)
    {
        return SignalWindows::blackman($M);
    }

    public static function kaiser(int $M, float $beta = 14.0)
    {
        return SignalWindows::kaiser($M, $beta);
    }

    public static function resample($x, int $num)
    {
        return SignalResample::resample($x, $num);
    }

    public static function periodogram($x): array
    {
        return SignalSpectral::periodogram($x);
    }

    public static function welch($x, int $nperseg = 8): array
    {
        return SignalSpectral::welch($x, $nperseg);
    }

    public static function stft($x, int $nperseg = 8, int $noverlap = 4)
    {
        return SignalSTFT::stft($x, $nperseg, $noverlap);
    }

    public static function istft(array $Zxx, int $nperseg = 8, int $noverlap = 4)
    {
        return SignalSTFT::istft($Zxx, $nperseg, $noverlap);
    }

    public static function find_peaks(array $x, float $height = null)
    {
        return SignalPeaks::find_peaks($x, $height);
    }

    // Linear algebra
    public static function svd($a)
    {
        return LinalgSVD::svd($a);
    }

    public static function eig($a)
    {
        return np::eig($a);
    }

    public static function qr($a)
    {
        return LinalgQR::qr($a);
    }

    public static function lu($a)
    {
        return LinalgLU::lu($a);
    }

    public static function solve($a, $b)
    {
        return LinalgSolve::solve($a, $b);
    }

    public static function det($a)
    {
        return LinalgDet::det($a);
    }

    public static function inv($a)
    {
        return LinalgInv::inv($a);
    }

    public static function norm($a)
    {
        return LinalgNorm::norm($a);
    }

    public static function pinv($a)
    {
        return LinalgPinv::pinv($a);
    }

    public static function matrix_rank($a)
    {
        return LinalgMatrixRank::matrix_rank($a);
    }

    public static function cond($a)
    {
        return LinalgCond::cond($a);
    }

    // Random / stats wrappers
    public static function normal($loc = 0.0, $scale = 1.0, $size = null)
    {
        return np::normal($loc, $scale, $size);
    }

    public static function poisson($lam = 1.0, $size = null)
    {
        return np::poisson($lam, $size);
    }

    public static function binomial($n, $p, $size = null)
    {
        return np::binomial($n, $p, $size);
    }

    public static function stats_norm(float $mu = 0.0, float $sigma = 1.0): NormalDist
    {
        return new NormalDist($mu, $sigma);
    }

    public static function stats_binom(int $n, float $p): BinomialDist
    {
        return new BinomialDist($n, $p);
    }

    public static function stats_poisson(float $lam = 1.0): PoissonDist
    {
        return new PoissonDist($lam);
    }

    public static function ttest_1samp($a, float $popmean = 0.0): array
    {
        return HypothesisTest::ttest_1samp($a, $popmean);
    }

    public static function linregress(array $x, array $y): array
    {
        return Regression::linregress($x, $y);
    }

    public static function minimize(callable $f, float $x0, ?array $bounds = null): array
    {
        return Minimize::minimize($f, $x0, $bounds);
    }

    public static function gradient_descent(callable $f, callable $grad, float $x0): array
    {
        return GradientDescent::optimize($f, $grad, $x0);
    }

    public static function newton_root(callable $f, callable $df, float $x0): array
    {
        return Newton::root($f, $df, $x0);
    }

    public static function curve_fit(callable $f, array $xdata, array $ydata, array $p0 = null): array
    {
        return CurveFit::curve_fit($f, $xdata, $ydata, $p0);
    }

    public static function root(callable $f, float $x0): array
    {
        return Root::root($f, $x0);
    }

    public static function least_squares(callable $fun, array $x0): array
    {
        return LeastSquares::least_squares($fun, $x0);
    }

    // Integrate / Interpolate top-level wrappers
    public static function quad(callable $f, float $a, float $b, int $n = 1000): float
    {
        return \SciPHP\Integrate::quad($f, $a, $b, $n);
    }

    public static function simps(array $y, ?array $x = null): float
    {
        return \SciPHP\Integrate::simps($y, $x);
    }

    public static function interp1d(array $x, array $y, float $xi): float
    {
        return \SciPHP\Interpolate::interp1d($x, $y, $xi);
    }
}
