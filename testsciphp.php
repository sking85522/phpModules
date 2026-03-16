<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<pre>";
echo "SciPHP Test Script Start...\n\n";

require_once __DIR__ . '/modules/numphp/autoload.php';
require_once __DIR__ . '/modules/numphp/NumPHP.php';
require_once __DIR__ . '/modules/sciphp/autoload.php';

use SciPHP\SciPHP as sp;
use NumPHP\NumPHP as np;

function print_arr3($label, $arr) {
    echo $label . "\n";
    print_r($arr);
}

// Signal
$sig = np::array([1,2,3,4]);
print_arr3("fft:", sp::fft($sig)->getData());
print_arr3("ifft:", sp::ifft(sp::fft($sig))->getData());
print_arr3("convolve:", sp::convolve(np::array([1,2]), np::array([1,2]))->getData());
print_arr3("correlate:", sp::correlate(np::array([1,2]), np::array([2,1]))->getData());
print_arr3("moving_average:", sp::moving_average(np::array([1,2,3,4]), 2)->getData());
print_arr3("lowpass:", sp::lowpass(np::array([1,2,3,4]), 0.3)->getData());
print_arr3("filtfilt:", sp::filtfilt(np::array([1,2,3,4]), 0.3)->getData());
print_arr3("hamming:", sp::hamming(4)->getData());
print_arr3("hann:", sp::hann(4)->getData());
print_arr3("blackman:", sp::blackman(4)->getData());
print_arr3("kaiser:", sp::kaiser(4, 5)->getData());
print_arr3("resample:", sp::resample(np::array([1,2,3,4]), 6)->getData());
[$psd, $freq] = sp::periodogram(np::array([1,2,3,4]));
print_arr3("periodogram psd:", $psd->getData());
[$wpsd, $wfreq] = sp::welch(np::array([1,2,3,4,5,6,7,8]), 4);
print_arr3("welch psd:", $wpsd->getData());
[$Zxx, $fgrid] = sp::stft(np::array([1,2,3,4,5,6,7,8]), 4, 2);
print_arr3("stft:", $Zxx->getData());
print_arr3("istft:", sp::istft($Zxx->getData(), 4, 2)->getData());
print_arr3("find_peaks:", sp::find_peaks([0,1,0,2,0,1,0]));

echo "integrate quad: " . \SciPHP\Integrate::quad(fn($x)=>$x*$x, 0, 1) . "\n";
echo "integrate simps: " . \SciPHP\Integrate::simps([0,1,4]) . "\n";
echo "integrate simpson: " . \SciPHP\Integrate::simpson([0,1,4]) . "\n";
print_arr3("integrate cumulative_simpson:", \SciPHP\Integrate::cumulative_simpson([0,1,4,9]));
echo "integrate romb: " . \SciPHP\Integrate::romb([0,1,4,9], 1.0) . "\n";
echo "integrate nsum: " . \SciPHP\Integrate::nsum(fn($k)=>$k, 1, 5) . "\n";
print_arr3("integrate quad_vec:", \SciPHP\Integrate::quad_vec(fn($x)=>[$x, $x*$x], 0, 1));
echo "integrate tanhsinh: " . \SciPHP\Integrate::tanhsinh(fn($x)=>$x*$x, 0, 1) . "\n";
echo "interp1d: " . \SciPHP\Interpolate::interp1d([0,1,2],[0,1,4],1.5) . "\n";
echo "spline: " . \SciPHP\Interpolate::spline([0,1,2],[0,1,4],1.5) . "\n";
print_arr3("differentiate jacobian:", \SciPHP\Differentiate::jacobian(fn($v)=>[$v[0]*$v[0], $v[0]+$v[1]], [2,3]));
print_arr3("differentiate hessian:", \SciPHP\Differentiate::hessian(fn($v)=>$v[0]*$v[0]+$v[1]*$v[1], [2,3]));

// Linear algebra
$A = np::array([[1,2],[3,4]]);
[$Q,$R] = sp::qr($A);
print_arr3("QR Q:", $Q->getData());
print_arr3("QR R:", $R->getData());
[$U,$S,$Vt] = sp::svd($A);
print_arr3("SVD U:", $U->getData());
print_arr3("SVD S:", $S->getData());
print_arr3("SVD Vt:", $Vt->getData());
[$L,$U2] = sp::lu($A);
print_arr3("LU L:", $L->getData());
print_arr3("LU U:", $U2->getData());
print_arr3("solve:", sp::solve($A, np::array([5,11]))->getData());
echo "det: " . sp::det($A) . "\n";
print_arr3("inv:", sp::inv($A)->getData());
echo "norm: " . sp::norm($A) . "\n";
print_arr3("pinv:", sp::pinv($A)->getData());
echo "matrix_rank: " . sp::matrix_rank($A) . "\n";
echo "cond: " . sp::cond($A) . "\n";

// Stats
$norm = sp::stats_norm(0,1);
echo "norm pdf(0): " . $norm->pdf(0) . "\n";
echo "norm cdf(0): " . $norm->cdf(0) . "\n";
print_arr3("norm rvs:", $norm->rvs([2,2])->getData());

$bin = sp::stats_binom(10, 0.5);
echo "binom pmf(3): " . $bin->pdf(3) . "\n";
echo "binom cdf(3): " . $bin->cdf(3) . "\n";
print_arr3("binom rvs:", $bin->rvs([2,2])->getData());

 $pois = sp::stats_poisson(3.0);
 echo "poisson pmf(2): " . $pois->pdf(2) . "\n";
 echo "poisson cdf(2): " . $pois->cdf(2) . "\n";
 print_arr3("poisson rvs:", $pois->rvs([2,2])->getData());

[$t, $p] = sp::ttest_1samp(np::array([1,2,3,4]), 2.5);
echo "ttest_1samp t: " . $t . "\n";
print_arr3("linregress:", sp::linregress([1,2,3], [2,4,6]));

// Optimization
$min = sp::minimize(fn($x) => ($x-2)*($x-2), 0.0, [-5,5]);
print_arr3("minimize:", $min);
$gd = sp::gradient_descent(fn($x)=>($x-2)*($x-2), fn($x)=>2*($x-2), 0.0);
print_arr3("gradient_descent:", $gd);
$root = sp::newton_root(fn($x)=>$x*$x-2, fn($x)=>2*$x, 1.0);
print_arr3("newton_root:", $root);

$cf = sp::curve_fit(function ($x, $p) { return $p[0] * $x + $p[1]; }, [0,1,2], [1,3,5], [0,0]);
print_arr3("curve_fit:", $cf);
$rt = sp::root(fn($x)=>$x*$x-2, 1.0);
print_arr3("root:", $rt);
$ls = sp::least_squares(function ($p) { return [($p[0]*0 + $p[1]) - 1, ($p[0]*1 + $p[1]) - 3, ($p[0]*2 + $p[1]) - 5]; }, [0,0]);
print_arr3("least_squares:", $ls);

echo "\n--- Phase 7: Sparse/Spatial/NDImage + IO/Datasets/Cluster ---\n";
print_arr3("Spatial distance:", \SciPHP\Spatial::distance([0,0], [1,1]));
print_arr3("Spatial cdist:", \SciPHP\Spatial::cdist([[0,0],[1,1]], [[1,0],[0,1]]));
print_arr3("Sparse csr_matrix:", \SciPHP\Sparse::csr_matrix([[1,0],[0,1]]));
print_arr3("Ndimage gaussian_filter:", \SciPHP\Ndimage::gaussian_filter([[1,2],[3,4]], 1.0));
print_arr3("IO mmwrite:", \SciPHP\IO::mmwrite('out.mtx', [[1,0],[0,1]]));
print_arr3("Datasets list:", \SciPHP\Datasets::list());
print_arr3("Cluster kmeans:", \SciPHP\Cluster::kmeans([[0,0],[1,1]], 2));

echo "\nSciPHP Test Script Finished.\n";
