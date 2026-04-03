<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<pre>";
echo "NumPHP Advanced Test Script Start...\n\n";

require_once __DIR__ . '/modules/numphp/autoload.php';
require_once __DIR__ . '/modules/numphp/NumPHP.php';

use NumPHP\NumPHP as np;
use NumPHP\Indexing\Slice;
use NumPHP\Indexing\BooleanIndex;
use NumPHP\Indexing\FancyIndex;

function print_arr2($label, $arr) {
    echo $label . "\n";
    print_r($arr);
}

// UFunc + dtype promotion
echo "--- UFunc + DType Promotion ---\n";
$a = np::array([[1],[2]]);
$b = np::array([10, 20, 30]);
$c = np::add($a, $b);
print_arr2("Broadcast add (2x1 + 1x3):", $c->getData());
echo "dtype: " . $c->getDType() . "\n\n";

$i = np::array([1, 2]);
$f = np::array([1.5, 2.5]);
$mix = np::add($i, $f);
print_arr2("int + float:", $mix->getData());
echo "dtype: " . $mix->getDType() . "\n\n";

$cmp = np::greater($i, 1);
print_arr2("greater comparison:", $cmp->getData());
echo "dtype: " . $cmp->getDType() . "\n\n";

$div = np::divide($i, np::array([2, 4]));
print_arr2("divide:", $div->getData());
echo "dtype: " . $div->getDType() . "\n\n";

$bw = np::bitwise_and(np::array([1, 2]), np::array([3, 1]));
print_arr2("bitwise_and:", $bw->getData());
echo "dtype: " . $bw->getDType() . "\n\n";

$lg = np::logical_and(np::array([1, 0]), np::array([true, false]));
print_arr2("logical_and:", $lg->getData());
echo "dtype: " . $lg->getDType() . "\n\n";

echo "add_reduce: ";
var_export(np::add_reduce(np::array([1,2,3]))); echo "\n";
print_arr2("add_accumulate:", np::add_accumulate(np::array([1,2,3]))->getData());
print_arr2("add_outer:", np::add_outer(np::array([1,2]), np::array([10,20]))->getData());

echo "multiply_reduce: ";
var_export(np::multiply_reduce(np::array([1,2,3]))); echo "\n";
print_arr2("multiply_accumulate:", np::multiply_accumulate(np::array([1,2,3]))->getData());
print_arr2("multiply_outer:", np::multiply_outer(np::array([1,2]), np::array([3,4]))->getData());

echo "\n--- Complex DType ---\n";
$c1 = np::array([[1, 2], [3, 4]]); // normal
$c2 = np::array([[ [1,0], [0,1] ], [ [2,0], [0,2] ]]); // complex values
$c3 = np::add($c2, $c2);
print_arr2("complex add:", $c3->getData());
print_arr2("complex abs:", np::absolute($c3)->getData());

// Slicing / indexing
echo "--- Slicing / Indexing ---\n";
$m = np::array([[1,2,3],[4,5,6]]);
$s = Slice::slice(0, 2, 1);
$sub = $m->get([0, $s]);
if ($sub instanceof \NumPHP\Core\NDArray) {
    print_arr2("row0, cols0-1:", $sub->getData());
} else {
    var_export($sub); echo "\n";
}

$m->set([1, Slice::slice(0, 2, 1)], 99);
print_arr2("after set row1 cols0-1 to 99:", $m->getData());

$m2 = np::array([[[1,2],[3,4]], [[5,6],[7,8]]]);
$ell = $m2->get(['...', 1]);
if ($ell instanceof \NumPHP\Core\NDArray) {
    print_arr2("ellipsis select last axis index 1:", $ell->getData());
} else {
    var_export($ell); echo "\n";
}

$na = $m->get([np::newaxis(), 0, $s]);
if ($na instanceof \NumPHP\Core\NDArray) {
    print_arr2("newaxis added:", $na->getData());
}

$mask = np::array([true, false, true, false]);
$boolSel = BooleanIndex::booleanIndex(np::array([10,20,30,40]), $mask);
print_arr2("boolean index:", $boolSel->getData());

$fancySel = FancyIndex::fancyIndex(np::array([10,20,30,40]), [3,1]);
print_arr2("fancy index:", $fancySel->getData());

echo "\n--- Views / Strides ---\n";
$v = $m->view();
echo "isView: " . ($v->isView() ? "true" : "false") . "\n";
print_arr2("strides:", $v->getStrides());
$v->set([0, 0], 123);
print_arr2("base after view set:", $m->getData());

echo "\n--- FFT / IFFT ---\n";
$sig = np::array([1,2,3,4]);
$fft = np::fft($sig);
print_arr2("fft:", $fft->getData());
$ifft = np::ifft($fft);
print_arr2("ifft:", $ifft->getData());

echo "\n--- Random Normal ---\n";
$n1 = np::normal(0, 1, [2,2]);
if ($n1 instanceof \NumPHP\Core\NDArray) {
    print_arr2("normal(0,1,[2,2]):", $n1->getData());
} else {
    var_export($n1); echo "\n";
}

echo "\n--- Random Poisson/Binomial ---\n";
$p1 = np::poisson(3.0, [2,2]);
if ($p1 instanceof \NumPHP\Core\NDArray) {
    print_arr2("poisson(3,[2,2]):", $p1->getData());
}
$b1 = np::binomial(10, 0.5, [2,2]);
if ($b1 instanceof \NumPHP\Core\NDArray) {
    print_arr2("binomial(10,0.5,[2,2]):", $b1->getData());
}

echo "\n--- Complex exp/log/sin/cos ---\n";
$cz = np::array([[ [0,1], [1,1] ]]);
print_arr2("exp:", np::exp($cz)->getData());
print_arr2("log:", np::log($cz)->getData());
print_arr2("sin:", np::sin($cz)->getData());
print_arr2("cos:", np::cos($cz)->getData());

echo "\nNumPHP Advanced Test Script Finished.\n";
