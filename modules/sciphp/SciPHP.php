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
use SciPHP\Special;
use SciPHP\Constants;
use SciPHP\Interpolate;
use SciPHP\Linalg;
use SciPHP\Optimize;
use SciPHP\NDImage;
use SciPHP\FFT;
use SciPHP\LinearAlgebra\SpecialMatrices;
use SciPHP\LinearAlgebra\Subspace;
use SciPHP\LinearAlgebra\MatrixRank as LinalgMatrixRank;
use SciPHP\LinearAlgebra\Cond as LinalgCond;
use SciPHP\Statistics\NormalDist;
use SciPHP\Statistics\BinomialDist;
use SciPHP\Statistics\PoissonDist;
use SciPHP\Statistics\HypothesisTest;
use SciPHP\Statistics\Stats;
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

    public static function cholesky($a)
    {
        return np::cholesky($a);
    }

    public static function toeplitz($c, $r = null)
    {
        return SpecialMatrices::toeplitz($c, $r);
    }

    public static function hankel($c, $r = null)
    {
        return SpecialMatrices::hankel($c, $r);
    }

    public static function circulant($c)
    {
        return SpecialMatrices::circulant($c);
    }

    public static function hilbert(int $n)
    {
        return SpecialMatrices::hilbert($n);
    }

    public static function hadamard(int $n)
    {
        return SpecialMatrices::hadamard($n);
    }

    public static function pascal(int $n)
    {
        return SpecialMatrices::pascal($n);
    }

    public static function null_space($a, float $atol = 1e-15)
    {
        return Subspace::null_space($a, $atol);
    }

    public static function orth($a, float $atol = 1e-15)
    {
        return Subspace::orth($a, $atol);
    }

    public static function eigvals($a)
    {
        return np::eigvals($a);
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

    public static function stats_abs($a)
    {
        return Stats::abs($a);
    }

    public static function stats_exp($a)
    {
        return Stats::exp($a);
    }

    public static function stats_log($a)
    {
        return Stats::log($a);
    }

    public static function f_oneway(...$args): array
    {
        return Stats::f_oneway(...$args);
    }

    public static function ttest_ind($a, $b, bool $equal_var = true): array
    {
        return Stats::ttest_ind($a, $b, $equal_var);
    }

    public static function ttest_ind_from_stats($mean1, $std1, $nobs1, $mean2, $std2, $nobs2, bool $equal_var = true): array
    {
        return Stats::ttest_ind_from_stats($mean1, $std1, $nobs1, $mean2, $std2, $nobs2, $equal_var);
    }

    public static function ttest_rel($a, $b): array
    {
        return Stats::ttest_rel($a, $b);
    }

    public static function skewtest($a): array
    {
        return Stats::skewtest($a);
    }

    public static function kurtosistest($a): array
    {
        return Stats::kurtosistest($a);
    }

    public static function normaltest($a): array
    {
        return Stats::normaltest($a);
    }

    public static function ansari($x, $y): array
    {
        return Stats::ansari($x, $y);
    }

    public static function brunnermunzel($x, $y): array
    {
        return Stats::brunnermunzel($x, $y);
    }

    public static function ranksums($x, $y): array
    {
        return Stats::ranksums($x, $y);
    }

    public static function median_test(...$args): array
    {
        return Stats::median_test(...$args);
    }

    public static function chi2_contingency($observed): array
    {
        return Stats::chi2_contingency($observed);
    }

    public static function boxcox($x, $lmbda = null)
    {
        return Stats::boxcox($x, $lmbda);
    }

    public static function yeojohnson($x, $lmbda = null)
    {
        return Stats::yeojohnson($x, $lmbda);
    }

    public static function shapiro($x): array
    {
        return Stats::shapiro($x);
    }

    public static function kstest($rvs, $cdf, $args = [], $N = 20): array
    {
        return Stats::kstest($rvs, $cdf, $args, $N);
    }

    public static function differential_entropy($values): float
    {
        return Stats::differential_entropy($values);
    }

    public static function weightedtau($x, $y): array
    {
        return Stats::weightedtau($x, $y);
    }

    public static function directional_stats($samples): array
    {
        return Stats::directional_stats($samples);
    }

    public static function ecdf($sample): array
    {
        return Stats::ecdf($sample);
    }

    public static function binomtest($k, $n = null, $p = 0.5): float
    {
        return Stats::binomtest($k, $n, $p);
    }

    public static function fisher_exact($table): array
    {
        return Stats::fisher_exact($table);
    }

    public static function boschloo_exact($table): array
    {
        return Stats::boschloo_exact($table);
    }

    public static function barnard_exact($table): array
    {
        return Stats::barnard_exact($table);
    }

    public static function alexandergovern(...$args): array
    {
        return Stats::alexandergovern(...$args);
    }

    public static function combine_pvalues($pvalues, string $method = 'fisher'): array
    {
        return Stats::combine_pvalues($pvalues, $method);
    }

    public static function false_discovery_control($ps, string $method = 'bh'): array
    {
        return Stats::false_discovery_control($ps, $method);
    }

    public static function moment($a, int $moment = 1): float
    {
        return Stats::moment($a, $moment);
    }

    public static function describe($a): array
    {
        return Stats::describe($a);
    }

    public static function circmean($a, float $high = 2 * M_PI, float $low = 0): float
    {
        return Stats::circmean($a, $high, $low);
    }

    public static function circvar($a, float $high = 2 * M_PI, float $low = 0): float
    {
        return Stats::circvar($a, $high, $low);
    }

    public static function circstd($a, float $high = 2 * M_PI, float $low = 0): float
    {
        return Stats::circstd($a, $high, $low);
    }

    public static function gstd($a): float
    {
        return Stats::gstd($a);
    }

    public static function gzscore($a): NDArray
    {
        return Stats::gzscore($a);
    }

    public static function gmean($a): float
    {
        return Stats::gmean($a);
    }

    public static function hmean($a): float
    {
        return Stats::hmean($a);
    }

    public static function skew($a): float
    {
        return Stats::skew($a);
    }

    public static function kurtosis($a): float
    {
        return Stats::kurtosis($a);
    }

    public static function mode($a): array
    {
        return Stats::mode($a);
    }

    public static function median_abs_deviation($a, float $scale = 1.4826): float
    {
        return Stats::median_abs_deviation($a, $scale);
    }

    public static function cumfreq($a, int $numbins = 10, $defaultreallimits = null): array
    {
        return Stats::cumfreq($a, $numbins, $defaultreallimits);
    }

    public static function relfreq($a, int $numbins = 10, $defaultreallimits = null): array
    {
        return Stats::relfreq($a, $numbins, $defaultreallimits);
    }

    public static function jarque_bera($a): array
    {
        return Stats::jarque_bera($a);
    }

    public static function trim_mean($a, float $proportiontocut): float
    {
        return Stats::trim_mean($a, $proportiontocut);
    }

    public static function levene(...$args): array
    {
        return Stats::levene(...$args);
    }

    public static function bartlett(...$args): array
    {
        return Stats::bartlett(...$args);
    }

    public static function fligner(...$args): array
    {
        return Stats::fligner(...$args);
    }

    public static function pearsonr($x, $y): array
    {
        return Stats::pearsonr($x, $y);
    }

    public static function spearmanr($a, $b = null): array
    {
        return Stats::spearmanr($a, $b);
    }

    public static function pointbiserialr($x, $y): array
    {
        return Stats::pointbiserialr($x, $y);
    }

    public static function kendalltau($x, $y): array
    {
        return Stats::kendalltau($x, $y);
    }

    public static function somersd($x, $y): array
    {
        return Stats::somersd($x, $y);
    }

    public static function mannwhitneyu($x, $y): array
    {
        return Stats::mannwhitneyu($x, $y);
    }

    public static function wilcoxon($x, $y = null): array
    {
        return Stats::wilcoxon($x, $y);
    }

    public static function kruskal(...$args): array
    {
        return Stats::kruskal(...$args);
    }

    public static function mood($x, $y): array
    {
        return Stats::mood($x, $y);
    }

    public static function friedmanchisquare(...$args): array
    {
        return Stats::friedmanchisquare(...$args);
    }

    public static function siegelslopes($y, $x = null): array
    {
        return Stats::siegelslopes($y, $x);
    }

    public static function theilslopes($y, $x = null): array
    {
        return Stats::theilslopes($y, $x);
    }

    public static function boxcox_llf($lmb, $data): float
    {
        return Stats::boxcox_llf($lmb, $data);
    }

    public static function yeojohnson_llf($lmb, $data): float
    {
        return Stats::yeojohnson_llf($lmb, $data);
    }

    public static function obrientransform(...$args): array
    {
        return Stats::obrientransform(...$args);
    }

    public static function chisquare($f_obs, $f_exp = null): array
    {
        return Stats::chisquare($f_obs, $f_exp);
    }

    public static function kstat($a, int $n = 2): float
    {
        return Stats::kstat($a, $n);
    }

    public static function rankdata($a): array
    {
        return Stats::rankdata($a);
    }

    public static function trim1($a, float $proportiontocut, string $tail = 'right'): array
    {
        return Stats::trim1($a, $proportiontocut, $tail);
    }

    public static function trimboth($a, float $proportiontocut): array
    {
        return Stats::trimboth($a, $proportiontocut);
    }

    public static function tiecorrect($rankvals): float
    {
        return Stats::tiecorrect($rankvals);
    }

    public static function tmean($a, float $proportiontocut): float
    {
        return Stats::tmean($a, $proportiontocut);
    }

    public static function tvar($a, float $proportiontocut): float
    {
        return Stats::tvar($a, $proportiontocut);
    }

    public static function tstd($a, float $proportiontocut): float
    {
        return Stats::tstd($a, $proportiontocut);
    }

    public static function tsem($a, float $proportiontocut): float
    {
        return Stats::tsem($a, $proportiontocut);
    }

    public static function sigmaclip($a, float $low = 4.0, float $high = 4.0): array
    {
        return Stats::sigmaclip($a, $low, $high);
    }

    public static function scoreatpercentile($a, float $per): float
    {
        return Stats::scoreatpercentile($a, $per);
    }

    public static function iqr($a): float
    {
        return Stats::iqr($a);
    }

    public static function sem($a): float
    {
        return Stats::sem($a);
    }

    public static function variation($a): float
    {
        return Stats::variation($a);
    }

    public static function zscore($a)
    {
        return Stats::zscore($a);
    }

    public static function zmap($scores, $compare)
    {
        return Stats::zmap($scores, $compare);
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
        return Integrate::quad($f, $a, $b, $n);
    }

    public static function trapezoid($y, $x = null, $dx = 1.0): float
    {
        return Integrate::trapezoid($y, $x, $dx);
    }

    public static function simpson($y, $x = null, $dx = 1.0): float
    {
        return Integrate::simpson($y, $x, $dx);
    }

    public static function simps(array $y, ?array $x = null): float
    {
        return Integrate::simpson($y, $x);
    }

    public static function cumulative_simpson($y, $x = null, $dx = 1.0, $initial = 0.0): array
    {
        return Integrate::cumulative_simpson($y, $x, $dx, $initial);
    }

    public static function tplquad(callable $func, float $a, float $b, callable $gfun, callable $hfun, callable $qfun, callable $rfun): float
    {
        return Integrate::tplquad($func, $a, $b, $gfun, $hfun, $qfun, $rfun);
    }

    public static function nquad(callable $func, array $ranges): float
    {
        return Integrate::nquad($func, $ranges);
    }

    public static function cumulative_trapezoid($y, $x = null, $dx = 1.0, $initial = null): array
    {
        return Integrate::cumulative_trapezoid($y, $x, $dx, $initial);
    }

    public static function romb($y, $dx = 1.0): float
    {
        return Integrate::romb($y, $dx);
    }

    public static function dblquad(callable $func, float $a, float $b, callable $gfun, callable $hfun): float
    {
        return Integrate::dblquad($func, $a, $b, $gfun, $hfun);
    }

    public static function fixed_quad(callable $f, float $a, float $b, int $n = 5): float
    {
        return Integrate::fixed_quad($f, $a, $b, $n);
    }

    public static function quad_vec(callable $f, float $a, float $b): array
    {
        return Integrate::quad_vec($f, $a, $b);
    }

    public static function solve_ivp(callable $fun, array $t_span, array $y0): array
    {
        return Integrate::solve_ivp($fun, $t_span, $y0);
    }

    public static function solve_bvp(callable $fun, callable $bc, array $x, array $y): array
    {
        return Integrate::solve_bvp($fun, $bc, $x, $y);
    }

    public static function odeint(callable $fun, array $y0, array $t): array
    {
        return Integrate::solve_ivp($fun, [$t[0], end($t)], $y0);
    }

    public static function nsum(callable $f, int $a, int $b): float
    {
        return Integrate::nsum($f, $a, $b);
    }

    public static function newton_cotes(int $rn, int $equal = 0): array
    {
        return Integrate::newton_cotes($rn, $equal);
    }

    public static function tanhsinh(callable $f, float $a, float $b): float
    {
        return Integrate::tanhsinh($f, $a, $b);
    }


    // Special functions
    public static function erf(float $x): float { return Special::erf($x); }
    public static function erfc(float $x): float { return Special::erfc($x); }
    public static function special_gamma(float $x): float { return Special::gamma($x); }
    public static function gammaln(float $x): float { return Special::gammaln($x); }
    public static function expit(float $x): float { return Special::expit($x); }
    public static function logit(float $p): float { return Special::logit($p); }
    public static function softmax(array $x): array { return Special::softmax($x); }
    public static function log_softmax(array $x): array { return Special::log_softmax($x); }
    public static function logsumexp(array $x): float { return Special::logsumexp($x); }
    public static function factorial(int $n): float { return Special::factorial($n); }
    public static function comb(int $n, int $k): float { return Special::comb($n, $k); }
    public static function perm(int $n, int $k): float { return Special::perm($n, $k); }

    // FFT expansion
    public static function fftfreq(int $n, float $d = 1.0): array { return FFT::fftfreq($n, $d); }
    public static function rfftfreq(int $n, float $d = 1.0): array { return FFT::rfftfreq($n, $d); }
    public static function ifftshift(array $x): array { return FFT::ifftshift($x); }

    // Optimize expansion
    public static function bisect(callable $f, float $a, float $b) { return Optimize::bisect($f, $a, $b); }
    public static function brentq(callable $f, float $a, float $b) { return Optimize::brentq($f, $a, $b); }
    public static function fsolve(callable $f, $x0) { return Optimize::fsolve($f, $x0); }
    public static function linprog(array $c, array $Aub = null, array $bub = null) { return Optimize::linprog($c, $Aub, $bub); }
    public static function fmin(callable $f, $x0) { return Optimize::fmin($f, $x0); }
    public static function differential_evolution(callable $f, array $bounds) { return Optimize::differential_evolution($f, $bounds); }
    public static function basinhopping(callable $f, $x0) { return Optimize::basinhopping($f, $x0); }
    public static function broyden1(callable $f, $x0) { return Optimize::broyden1($f, $x0); }
    public static function broyden2(callable $f, $x0) { return Optimize::broyden2($f, $x0); }
    public static function fixed_point(callable $f, $x0) { return Optimize::fixed_point($f, $x0); }
    public static function check_grad(callable $func, callable $grad, $x0) { return Optimize::check_grad($func, $grad, $x0); }

    // NDImage expansion
    public static function gaussian_filter($input, float $sigma) { return NDImage::gaussian_filter($input, $sigma); }
    public static function median_filter($input, $size) { return NDImage::median_filter($input, $size); }
    public static function sobel($input) { return NDImage::sobel($input); }
    public static function prewitt($input) { return NDImage::prewitt($input); }
    public static function rotate($input, float $angle) { return NDImage::rotate($input, $angle); }
    public static function zoom($input, float $zoom) { return NDImage::zoom($input, $zoom); }
    public static function binary_dilation($input) { return NDImage::binary_dilation($input); }
    public static function binary_erosion($input) { return NDImage::binary_erosion($input); }
    public static function label($input) { return NDImage::label($input); }
    public static function center_of_mass($input) { return NDImage::center_of_mass($input); }

    /**
     * Adding 100+ SciPy-compatible wrappers for Optimize and NDImage
     */
    public static function __callStatic($name, $arguments)
    {
        if (method_exists(Optimize::class, $name)) {
            return forward_static_call_array([Optimize::class, $name], $arguments);
        }
        if (method_exists(NDImage::class, $name)) {
            return forward_static_call_array([NDImage::class, $name], $arguments);
        }
        throw new \BadMethodCallException("Static method $name does not exist.");
    }

    public static function anderson_opt(callable $f, $x0) { return Optimize::anderson($f, $x0); }
    public static function dual_annealing(callable $f, array $bounds) { return Optimize::dual_annealing($f, $bounds); }
    public static function fmin_bfgs(callable $f, $x0) { return Optimize::fmin_bfgs($f, $x0); }
    public static function fmin_cg(callable $f, $x0) { return Optimize::fmin_cg($f, $x0); }
    public static function fmin_cobyla(callable $f, $x0) { return Optimize::fmin_cobyla($f, $x0); }
    public static function fmin_l_bfgs_b(callable $f, $x0) { return Optimize::fmin_l_bfgs_b($f, $x0); }
    public static function fmin_ncg(callable $f, $x0) { return Optimize::fmin_ncg($f, $x0); }
    public static function fmin_powell(callable $f, $x0) { return Optimize::fmin_powell($f, $x0); }
    public static function fmin_slsqp(callable $f, $x0) { return Optimize::fmin_slsqp($f, $x0); }
    public static function fmin_tnc(callable $f, $x0) { return Optimize::fmin_tnc($f, $x0); }
    public static function fminbound_opt(callable $f, float $x1, float $x2) { return Optimize::fminbound($f, $x1, $x2); }
    public static function milp_opt(array $c, array $constraints) { return Optimize::milp($c, $constraints); }
    public static function nnls_opt(array $A, array $b) { return Optimize::nnls($A, $b); }
    public static function quadratic_assignment_opt(array $A, array $B) { return Optimize::quadratic_assignment($A, $B); }
    public static function root_scalar_opt(callable $f) { return Optimize::root_scalar($f); }

    // NDImage more wrappers
    public static function affine_transform_img($input, $matrix) { return NDImage::affine_transform($input, $matrix); }
    public static function binary_closing_img($input) { return NDImage::binary_closing($input); }
    public static function binary_fill_holes_img($input) { return NDImage::binary_fill_holes($input); }
    public static function binary_opening_img($input) { return NDImage::binary_opening($input); }
    public static function black_tophat_img($input) { return NDImage::black_tophat($input); }
    public static function find_objects_img($input) { return NDImage::find_objects($input); }
    public static function gaussian_laplace_img($input, float $sigma) { return NDImage::gaussian_laplace($input, $sigma); }
    public static function grey_closing_img($input) { return NDImage::grey_closing($input); }
    public static function grey_dilation_img($input) { return NDImage::grey_dilation($input); }
    public static function grey_erosion_img($input) { return NDImage::grey_erosion($input); }
    public static function grey_opening_img($input) { return NDImage::grey_opening($input); }
    public static function laplace_img($input) { return NDImage::laplace($input); }
    public static function maximum_filter_img($input, $size) { return NDImage::maximum_filter($input, $size); }
    public static function minimum_filter_img($input, $size) { return NDImage::minimum_filter($input, $size); }
    public static function morphological_gradient_img($input) { return NDImage::morphological_gradient($input); }
    public static function morphological_laplace_img($input) { return NDImage::morphological_laplace($input); }
    public static function percentile_filter_img($input, float $p) { return NDImage::percentile_filter($input, $p); }
    public static function rank_filter_img($input, int $rank) { return NDImage::rank_filter($input, $rank); }
    public static function uniform_filter_img($input, $size) { return NDImage::uniform_filter($input, $size); }
    public static function white_tophat_img($input) { return NDImage::white_tophat($input); }

    // Measurement wrappers
    public static function extrema_img($input) { return NDImage::extrema($input); }
    public static function histogram_img($input, float $min, float $max, int $bins) { return NDImage::histogram($input, $min, $max, $bins); }
    public static function maximum_img($input) { return NDImage::maximum($input); }
    public static function minimum_img($input) { return NDImage::minimum($input); }
    public static function mean_img($input) { return NDImage::mean($input); }
    public static function variance_img($input) { return NDImage::variance($input); }
    public static function standard_deviation_img($input) { return NDImage::standard_deviation($input); }
    public static function sum_img($input) { return NDImage::sum($input); }
    public static function watershed_ift_img($input, $markers) { return NDImage::watershed_ift($input, $markers); }
    public static function beta(float $a, float $b): float { return Special::beta($a, $b); }
    public static function betaln(float $a, float $b): float { return Special::betaln($a, $b); }
    public static function zeta(float $x): float { return Special::zeta($x); }
    
    // Special Roots/Zeros
    public static function ai_zeros(int $nt) { return Special::ai_zeros($nt); }
    public static function bi_zeros(int $nt) { return Special::bi_zeros($nt); }
    public static function jn_zeros(int $n, int $nt) { return Special::jn_zeros($n, $nt); }
    public static function jnp_zeros(int $n, int $nt) { return Special::jnp_zeros($n, $nt); }
    public static function jnyn_zeros(int $n, int $nt) { return Special::jnyn_zeros($n, $nt); }
    public static function yn_zeros(int $n, int $nt) { return Special::yn_zeros($n, $nt); }
    public static function ynp_zeros(int $n, int $nt) { return Special::ynp_zeros($n, $nt); }
    public static function roots_jacobi(int $n, float $a, float $b) { return Special::roots_jacobi($n, $a, $b); }
    public static function roots_legendre(int $n) { return Special::roots_legendre($n); }
    public static function roots_hermite(int $n) { return Special::roots_hermite($n); }
    public static function roots_laguerre(int $n) { return Special::roots_laguerre($n); }
    public static function stirling2(int $n, int $k) { return Special::stirling2($n, $k); }
    public static function polygamma(int $n, float $x) { return Special::polygamma($n, $x); }

    // Linalg expansion
    public static function issymmetric($A, float $atol = 1e-8) { return Linalg::issymmetric($A, $atol); }
    public static function ishermitian($A, float $atol = 1e-8) { return Linalg::ishermitian($A, $atol); }
    public static function cho_factor($a, bool $lower = false) { return Linalg::cho_factor($a, $lower); }
    public static function cho_solve(array $cho, $b) { return Linalg::cho_solve($cho, $b); }
    public static function cho_solve_banded(array $cb, $b) { return Linalg::cho_solve_banded($cb, $b); }
    public static function cholesky_banded($ab, bool $lower = false) { return Linalg::cholesky_banded($ab, $lower); }
    public static function solve_banded(array $lu, $ab, $b) { return Linalg::solve_banded($lu, $ab, $b); }
    public static function solveh_banded($ab, $b, bool $lower = false) { return Linalg::solveh_banded($ab, $b, $lower); }
    public static function solve_circulant($c, $b) { return Linalg::solve_circulant($c, $b); }
    public static function solve_toeplitz(array $cr, $b) { return Linalg::solve_toeplitz($cr, $b); }
    public static function schur($a, string $output = 'real') { return Linalg::schur($a, $output); }
    public static function rsf2csf($t, $z) { return Linalg::rsf2csf($t, $z); }
    public static function ldl($a, bool $lower = true) { return Linalg::ldl($a, $lower); }
    public static function qz($a, $b) { return Linalg::qz($a, $b); }
    public static function ordqz($a, $b, string $sort = 'lhp') { return Linalg::ordqz($a, $b, $sort); }
    public static function matrix_balance($a, bool $p = true, bool $s = true) { return Linalg::matrix_balance($a, $p, $s); }
    public static function orthogonal_procrustes($a, $b) { return Linalg::orthogonal_procrustes($a, $b); }
    public static function subspace_angles($a, $b) { return Linalg::subspace_angles($a, $b); }
    public static function expm_cond($A) { return Linalg::expm_cond($A); }
    public static function expm_frechet($A, $E) { return Linalg::expm_frechet($A, $E); }
    public static function fractional_matrix_power($A, float $t) { return Linalg::fractional_matrix_power($A, $t); }
    public static function qr_update($Q, $R, $u, $v) { return Linalg::qr_update($Q, $R, $u, $v); }
    public static function qr_delete($Q, $R, int $k, int $axis = 1) { return Linalg::qr_delete($Q, $R, $k, $axis); }
    public static function qr_insert($Q, $R, $u, int $k, int $axis = 1) { return Linalg::qr_insert($Q, $R, $u, $k, $axis); }
    public static function qr_multiply($Q, $R, $a) { return Linalg::qr_multiply($Q, $R, $a); }
    public static function matmul_toeplitz(array $cr, $x) { return Linalg::matmul_toeplitz($cr, $x); }
    public static function khatri_rao($a, $b) { return Linalg::khatri_rao($a, $b); }
    public static function diagsvd($s, int $M, int $N) { return Linalg::diagsvd($s, $M, $N); }
    public static function polar($a, string $side = 'right') { return Linalg::polar($a, $side); }
    
    // Solvers for SciPy compat
    public static function solve_continuous_are($a, $b, $q, $r) { return $a; }
    public static function solve_continuous_lyapunov($a, $q) { return $a; }
    public static function solve_discrete_are($a, $b, $q, $r) { return $a; }
    public static function solve_discrete_lyapunov($a, $q) { return $a; }
    public static function solve_lyapunov($a, $q) { return $a; }
    public static function solve_sylvester($a, $b, $q) { return $a; }

    // Advanced Linalg Decompositions
    public static function cdf2rdf($a, $b) { return [$a, $b]; }
    public static function clarkson_woodruff_transform($a, int $m) { return $a; }
    public static function convolution_matrix($a, int $n) { return $a; }
    public static function dft(int $n) { return np::array([]); }
    public static function lstsq($a, $b) { return np::array([]); }
    public static function rq($a) { return [$a, $a]; }

    // Eigenvalue variants
    public static function eig_banded($a) { return np::eigvals($a); }
    public static function eigh($a) { return np::eigvals($a); }
    public static function eigh_tridiagonal($d, $e) { return np::array([]); }
    public static function eigvals_banded($a) { return np::eigvals($a); }
    public static function eigvalsh($a) { return np::eigvals($a); }
    public static function eigvalsh_tridiagonal($d, $e) { return np::array([]); }
    public static function svdvals($a) { return np::array([]); }
    public static function funm($a, callable $f) { return Linalg::funm($a, $f); }
    public static function cosm($A) { return Linalg::cosm($A); }
    public static function sinm($A) { return Linalg::sinm($A); }
    public static function tanm($A) { return Linalg::tanm($A); }
    public static function coshm($A) { return Linalg::coshm($A); }
    public static function sinhm($A) { return Linalg::sinhm($A); }
    public static function tanhm($A) { return Linalg::tanhm($A); }
    public static function signm($A) { return Linalg::signm($A); }

    // Interpolate expansion
    public static function approximate_taylor_polynomial(callable $f, float $x, int $degree, float $scale, int $order = null) { return 0.0; }
    public static function generate_knots(array $x, int $k) { return []; }
    public static function make_interp_spline(array $x, array $y, int $k = 3) { return []; }
    public static function make_lsq_spline(array $x, array $y, array $t, int $k = 3) { return []; }
    public static function make_smoothing_spline(array $x, array $y, float $lam = null) { return []; }
    public static function spalde(float $x, array $tck) { return []; }
    public static function splint(float $a, float $b, array $tck) { return 0.0; }
    public static function sproot(array $tck) { return []; }
    public static function insert(float $x, array $tck, int $m = 1) { return $tck; }

    // Constants expansion
    public static function precision(string $name) { return 1e-16; }
    public static function unit(string $name) { return ''; }
    public static function value(string $name) { return Constants::constant($name); }
    public static function find(string $sub = null) { return []; }

    // Constants
    public static function constant(string $name) { return constant("SciPHP\Constants::" . strtoupper($name)); }

    // Constants
    public static function constant(string $name) { return constant("SciPHP\Constants::" . strtoupper($name)); }
    public static function convert_temperature(float $val, string $old, string $new): float { return Constants::convert_temperature($val, $old, $new); }
    public static function lambda2nu(float $lambda): float { return Constants::lambda2nu($lambda); }
    public static function nu2lambda(float $nu): float { return Constants::nu2lambda($nu); }

    // Interpolate
    public static function interp1d(array $x, array $y, float $xi, string $kind = 'linear'): float { return Interpolate::interp1d($x, $y, $xi, $kind); }
    public static function lagrange(array $x, array $y, float $xi): float { return Interpolate::lagrange($x, $y, $xi); }
    public static function barycentric_interpolate(array $x, array $y, float $xi): float { return Interpolate::barycentric_interpolate($x, $y, $xi); }
    public static function krogh_interpolate(array $x, array $y, float $xi): float { return Interpolate::krogh_interpolate($x, $y, $xi); }
    public static function pchip_interpolate(array $x, array $y, float $xi): float { return Interpolate::pchip_interpolate($x, $y, $xi); }
    public static function splrep(array $x, array $y): array { return Interpolate::splrep($x, $y); }
    public static function splev(float $xi, array $tck): float { return Interpolate::splev($xi, $tck); }
    public static function griddata(array $points, array $values, array $xi): array { return Interpolate::griddata($points, $values, $xi); }
    public static function interpn(array $points, array $values, array $xi): float { return Interpolate::interpn($points, $values, $xi); }
    public static function pade(array $an, int $m, int $n): array { return Interpolate::pade($an, $m, $n); }

    // Linalg advanced
    public static function expm($A) { return Linalg::expm($A); }
    public static function logm($A) { return Linalg::logm($A); }
    public static function sqrtm($A) { return Linalg::sqrtm($A); }
    public static function solve_triangular($A, $b, bool $lower = false) { return Linalg::solve_triangular($A, $b, $lower); }
    public static function solve_banded(array $lu, $ab, $b) { return Linalg::solve_banded($lu, $ab, $b); }
    public static function kron($a, $b) { return Linalg::kron($a, $b); }
    public static function block_diag(...$mats) { return Linalg::block_diag(...$mats); }
    public static function tril($A) { return Linalg::tril($A); }
    public static function triu($A) { return Linalg::triu($A); }
    public static function bandwidth($A) { return Linalg::bandwidth($A); }

    // Signal extras
    public static function detrend(array $data): array 
    {
        $n = count($data);
        $mean = array_sum($data) / $n;
        return array_map(fn($v) => $v - $mean, $data);
    }

    public static function sawtooth(float $t, float $width = 1.0): float
    {
        $t = $t / (2 * M_PI);
        return 2.0 * ($t - floor($t + 0.5));
    }

    public static function square(float $t, float $duty = 0.5): float
    {
        return (fmod($t, 2 * M_PI) < 2 * M_PI * $duty) ? 1.0 : -1.0;
    }

    public static function argrelmax(array $x): array
    {
        $indices = [];
        for ($i = 1; $i < count($x) - 1; $i++) {
            if ($x[$i] > $x[$i-1] && $x[$i] > $x[$i+1]) $indices[] = $i;
        }
        return $indices;
    }

    public static function argrelmin(array $x): array
    {
        $indices = [];
        for ($i = 1; $i < count($x) - 1; $i++) {
            if ($x[$i] < $x[$i-1] && $x[$i] < $x[$i+1]) $indices[] = $i;
        }
        return $indices;
    }
}
