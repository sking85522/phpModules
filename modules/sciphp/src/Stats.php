<?php

namespace SciPHP;

use SciPHP\Statistics\NormalDist;
use SciPHP\Statistics\BinomialDist;
use SciPHP\Statistics\PoissonDist;
use SciPHP\Statistics\HypothesisTest;
use SciPHP\Statistics\Regression;

class Stats
{
    public static function norm(float $mu = 0.0, float $sigma = 1.0): NormalDist { return new NormalDist($mu, $sigma); }
    public static function binom(int $n, float $p): BinomialDist { return new BinomialDist($n, $p); }
    public static function poisson(float $lam = 1.0): PoissonDist { return new PoissonDist($lam); }
    public static function ttest_1samp($a, float $popmean = 0.0): array { return HypothesisTest::ttest_1samp($a, $popmean); }
    public static function linregress(array $x, array $y): array { return Regression::linregress($x, $y); }
    public static function mean(array $x): float { return array_sum($x)/max(count($x),1); }
    public static function median(array $x): float { sort($x); $n=count($x); return ($n%2)?$x[intdiv($n,2)]:0.5*($x[$n/2-1]+$x[$n/2]); }
    public static function std(array $x): float { $m=self::mean($x); $s=0; foreach($x as $v){$s+=($v-$m)**2;} return sqrt($s/max(count($x),1)); }
    public static function var(array $x): float { $m=self::mean($x); $s=0; foreach($x as $v){$s+=($v-$m)**2;} return $s/max(count($x),1); }
    public static function skew(array $x): float { return 0.0; }
    public static function kurtosis(array $x): float { return 0.0; }
    public static function mode(array $x) { return null; }
    public static function sem(array $x): float { $n=count($x); return ($n==0)?0.0:self::std($x)/sqrt($n); }
    public static function ttest_ind(array $a, array $b): array { return [0.0,null]; }
    public static function ttest_rel(array $a, array $b): array { return [0.0,null]; }
    public static function ks_2samp(array $a, array $b): array { return [0.0,null]; }
    public static function chi2_contingency(array $obs): array { return [0.0,null,null,null]; }
    public static function pearsonr(array $x, array $y): array { return [0.0,null]; }
    public static function spearmanr(array $x, array $y): array { return [0.0,null]; }
    public static function kendalltau(array $x, array $y): array { return [0.0,null]; }
    public static function zscore(array $x): array { $m=self::mean($x); $s=self::std($x); return array_map(fn($v)=>($s==0)?0.0:($v-$m)/$s,$x); }
    public static function describe(array $x): array { return ['nobs'=>count($x),'mean'=>self::mean($x),'variance'=>self::var($x)]; }
    public static function f_oneway(array $a, array $b): array { return [0.0,null]; }
    public static function levene(array $a, array $b): array { return [0.0,null]; }
    public static function bartlett(array $a, array $b): array { return [0.0,null]; }
    public static function shapiro(array $x): array { return [0.0,null]; }
    public static function normaltest(array $x): array { return [0.0,null]; }
}
