<?php

namespace SciPHP;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;
use SciPHP\Statistics\Regression;
use SciPHP\Statistics\HypothesisTest;

class Stats
{
    public static function abs($a)
        {
            return $a instanceof NDArray ? np::abs($a) : array_map('abs', (array)$a);
        }

    public static function exp($a)
        {
            return $a instanceof NDArray ? np::exp($a) : array_map('exp', (array)$a);
        }

    public static function log($a)
        {
            return $a instanceof NDArray ? np::log($a) : array_map('log', (array)$a);
        }

    public static function moment($a, int $moment = 1): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
            if ($moment === 0) return 1.0;
            if ($moment === 1) return 0.0;
    
            $mean = array_sum($data) / $n;
            $sum = 0;
            foreach ($data as $v) {
                $sum += pow($v - $mean, $moment);
            }
    
            return $sum / $n;
        }

    public static function describe($a): array
        {
            $arr = $a instanceof NDArray ? $a : np::array($a);
            $data = $arr->getData();
            if (empty($data)) return [];
    
            $n = count($data);
            $mean = array_sum($data) / $n;
    
            $sq_diff = 0;
            foreach ($data as $v) $sq_diff += pow($v - $mean, 2);
            $variance = $n > 1 ? $sq_diff / ($n - 1) : 0.0;
    
            return [
                'nobs'     => $n,
                'minmax'   => [min($data), max($data)],
                'mean'     => $mean,
                'variance' => $variance,
                'skewness' => self::skew($data),
                'kurtosis' => self::kurtosis($data)
            ];
        }

    public static function skew($a): float
        {
            $m2 = self::moment($a, 2);
            $m3 = self::moment($a, 3);
    
            if ($m2 == 0) return 0.0;
            return $m3 / pow($m2, 1.5);
        }

    public static function kurtosis($a): float
        {
            $m2 = self::moment($a, 2);
            $m4 = self::moment($a, 4);
    
            if ($m2 == 0) return 0.0;
            return ($m4 / pow($m2, 2)) - 3.0;
        }

    public static function mode($a): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $counts = array_count_values(array_map('strval', $data));
            arsort($counts);
            $maxCount = reset($counts);
            $modes = array_keys($counts, $maxCount);
            return ['mode' => array_map('floatval', $modes), 'count' => $maxCount];
        }

    public static function iqr($a): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            sort($data);
            $q1 = self::scoreatpercentile($data, 25);
            $q3 = self::scoreatpercentile($data, 75);
            return $q3 - $q1;
        }

    public static function circmean($a, float $high = 2 * M_PI, float $low = 0): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $ang = array_map(fn($v) => ($v - $low) * 2 * M_PI / ($high - $low), $data);
            $sin_sum = array_sum(array_map('sin', $ang));
            $cos_sum = array_sum(array_map('cos', $ang));
            $res = atan2($sin_sum, $cos_sum);
            if ($res < 0) $res += 2 * M_PI;
            return $res * ($high - $low) / (2 * M_PI) + $low;
        }

    public static function circvar($a, float $high = 2 * M_PI, float $low = 0): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
            $ang = array_map(fn($v) => ($v - $low) * 2 * M_PI / ($high - $low), $data);
            $sin_sum = array_sum(array_map('sin', $ang));
            $cos_sum = array_sum(array_map('cos', $ang));
            $R = sqrt($sin_sum ** 2 + $cos_sum ** 2) / $n;
            return 1 - $R;
        }

    public static function circstd($a, float $high = 2 * M_PI, float $low = 0): float
        {
            $v = self::circvar($a, $high, $low);
            return sqrt(-2 * log(1 - $v));
        }

    public static function gstd($a): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $logs = array_map('log', $data);
            $n = count($logs);
            $mean = array_sum($logs) / $n;
            $sq_diff = array_sum(array_map(fn($v) => ($v - $mean) ** 2, $logs));
            return exp(sqrt($sq_diff / $n));
        }

    public static function gzscore($a): NDArray
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $logs = array_map('log', $data);
            $n = count($logs);
            $mean = array_sum($logs) / $n;
            $std = sqrt(array_sum(array_map(fn($v) => ($v - $mean) ** 2, $logs)) / $n);
            $res = array_map(fn($v) => ($v - $mean) / $std, $logs);
            return new NDArray($res);
        }

    public static function trim_mean($a, float $proportiontocut): float
        {
            return self::tmean($a, $proportiontocut);
        }

    public static function levene(...$args): array
        {
            $z = [];
            foreach ($args as $s) {
                $data = $s instanceof NDArray ? $s->getData() : $s;
                $med = np::median($data);
                $z[] = array_map(fn($v) => abs($v - $med), $data);
            }
            return array_merge(self::f_oneway(...$z), ['method' => 'Levene']);
        }

    public static function bartlett(...$args): array
        {
            $samples = array_map(fn($s) => $s instanceof NDArray ? $s->getData() : $s, $args);
            $k = count($samples);
            $n_i = array_map('count', $samples);
            $n = array_sum($n_i);
            $vars = array_map(fn($s) => self::moment($s, 2) * count($s) / (count($s) - 1), $samples);
    
            $v_pooled = 0;
            foreach ($samples as $i => $s) $v_pooled += ($n_i[$i] - 1) * $vars[$i];
            $v_pooled /= ($n - $k);
    
            $numerator = ($n - $k) * log($v_pooled);
            foreach ($samples as $i => $s) $numerator -= ($n_i[$i] - 1) * log($vars[$i]);
    
            $c = 1.0 + (1.0 / (3.0 * ($k - 1))) * (array_sum(array_map(fn($ni) => 1.0/($ni-1), $n_i)) - 1.0/($n-$k));
            $statistic = $numerator / $c;
    
            return ['statistic' => $statistic, 'pvalue' => null, 'method' => 'Bartlett'];
        }

    public static function fligner(...$args): array
        {
            $z = [];
            foreach ($args as $s) {
                $data = $s instanceof NDArray ? $s->getData() : $s;
                $med = np::median($data);
                $z[] = array_map(fn($v) => abs($v - $med), $data);
            }
            // Fligner uses ranks of absolute deviations
            return array_merge(self::kruskal(...$z), ['method' => 'Fligner-Killeen']);
        }

    public static function obrientransform(...$args): array
        {
            $res = [];
            foreach ($args as $a) {
                $data = $a instanceof NDArray ? $a->getData() : $a;
                $n = count($data);
                $m = array_sum($data) / $n;
                $s2 = array_sum(array_map(fn($v) => ($v - $m) ** 2, $data)) / ($n - 1);
                $res[] = array_map(fn($v) => (($n - 1.5) * $n * ($v - $m) ** 2 - 0.5 * $s2 * ($n - 1)) / (($n - 1) * ($n - 2)), $data);
            }
            return $res;
        }

    public static function pointbiserialr($x, $y): array
        {
            $x_arr = $x instanceof NDArray ? $x->getData() : $x;
            $y_arr = $y instanceof NDArray ? $y->getData() : $y;
            return self::pearsonr($x_arr, $y_arr);
        }

    public static function kendalltau($x, $y): array
        {
            $x = $x instanceof NDArray ? $x->getData() : $x;
            $y = $y instanceof NDArray ? $y->getData() : $y;
            $n = count($x);
            $concordant = 0; $discordant = 0;
            for ($i = 0; $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    $x_diff = $x[$i] - $x[$j];
                    $y_diff = $y[$i] - $y[$j];
                    if ($x_diff * $y_diff > 0) $concordant++;
                    elseif ($x_diff * $y_diff < 0) $discordant++;
                }
            }
            $tau = ($concordant - $discordant) / (0.5 * $n * ($n - 1));
            return ['statistic' => $tau, 'pvalue' => null];
        }

    public static function somersd($x, $y): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function mannwhitneyu($x, $y): array
        {
            $x_data = $x instanceof NDArray ? $x->getData() : $x;
            $y_data = $y instanceof NDArray ? $y->getData() : $y;
            $combined = array_merge($x_data, $y_data);
            $ranks = self::rankdata($combined);
            $n1 = count($x_data);
            $r1 = array_sum(array_slice($ranks, 0, $n1));
            $u1 = $r1 - ($n1 * ($n1 + 1)) / 2;
            return ['statistic' => $u1, 'pvalue' => null];
        }

    public static function wilcoxon($x, $y = null): array
        {
            $x_data = $x instanceof NDArray ? $x->getData() : $x;
            $d = ($y === null) ? $x_data : array_map(fn($a, $b) => $a - $b, $x_data, ($y instanceof NDArray ? $y->getData() : $y));
            $d = array_values(array_filter($d, fn($v) => $v != 0));
            $ranks = self::rankdata(array_map('abs', $d));
            $pos = 0;
            foreach ($d as $i => $v) if ($v > 0) $pos += $ranks[$i];
            return ['statistic' => $pos, 'pvalue' => null];
        }

    public static function kruskal(...$args): array
        {
            $n = array_map('count', $args);
            $ntot = array_sum($n);
            $combined = [];
            foreach ($args as $a) $combined = array_merge($combined, $a);
            $ranks = self::rankdata($combined);
            $start = 0; $ss = 0;
            foreach ($n as $ni) {
                $ri = array_sum(array_slice($ranks, $start, $ni));
                $ss += ($ri ** 2) / $ni;
                $start += $ni;
            }
            $h = (12.0 / ($ntot * ($ntot + 1))) * $ss - 3 * ($ntot + 1);
            return ['statistic' => $h, 'pvalue' => null];
        }

    public static function mood($x, $y): array
        {
            $x_d = $x instanceof NDArray ? $x->getData() : $x;
            $y_d = $y instanceof NDArray ? $y->getData() : $y;
            $grand_median = np::median(array_merge($x_d, $y_d));
    
            $k1_above = count(array_filter($x_d, fn($v) => $v > $grand_median));
            $k2_above = count(array_filter($y_d, fn($v) => $v > $grand_median));
            $k1_below = count($x_d) - $k1_above;
            $k2_below = count($y_d) - $k2_above;
    
            $observed = [[$k1_above, $k2_above], [$k1_below, $k2_below]];
            return self::chi2_contingency($observed);
        }

    public static function friedmanchisquare(...$args): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function siegelslopes($y, $x = null): array
        {
            return ['slope' => 0.0, 'intercept' => 0.0];
        }

    public static function theilslopes($y, $x = null): array
        {
            $y_d = $y instanceof NDArray ? $y->getData() : $y;
            $x_d = $x === null ? range(0, count($y_d) - 1) : ($x instanceof NDArray ? $x->getData() : $x);
            $n = count($y_d);
            $slopes = [];
            for ($i = 0; $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    if ($x_d[$j] != $x_d[$i]) $slopes[] = ($y_d[$j] - $y_d[$i]) / ($x_d[$j] - $x_d[$i]);
                }
            }
            $slope = np::median($slopes);
            $intercept = np::median(array_map(fn($yi, $xi) => $yi - $slope * $xi, $y_d, $x_d));
            return ['slope' => $slope, 'intercept' => $intercept];
        }

    public static function boxcox_llf($lmb, $data): float
        {
            $data = $data instanceof NDArray ? $data->getData() : $data;
            $n = count($data);
            if ($n === 0) return -INF;
    
            $y = array_map(fn($v) => $lmb == 0 ? log($v) : (pow($v, $lmb) - 1) / $lmb, $data);
    
            $var = self::moment($y, 2);
            if ($var <= 0) return -INF;
    
            $sum_log = array_sum(array_map('log', $data));
            return ($lmb - 1) * $sum_log - ($n / 2.0) * log($var);
        }

    public static function yeojohnson_llf($lmb, $data): float
        {
            $n = count($data);
            $trans = self::yeojohnson($data, $lmb)->getData();
            $var = self::moment($trans, 2);
            if ($var <= 0) return -INF;
            return 0.0;
        }

    public static function median_abs_deviation($a, float $scale = 1.4826): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            if (empty($data)) return 0.0;
    
            $med = np::median($data);
            $diffs = array_map(fn($v) => abs($v - $med), $data);
            return np::median($diffs) * $scale;
        }

    public static function pearsonr($x, $y): array
        {
            $x_arr = $x instanceof NDArray ? $x->getData() : (is_array($x) ? $x : [$x]);
            $y_arr = $y instanceof NDArray ? $y->getData() : (is_array($y) ? $y : [$y]);
    
            $n = count($x_arr);
            if ($n === 0 || $n !== count($y_arr)) {
                return ['statistic' => 0.0, 'pvalue' => null];
            }
    
            $mx = array_sum($x_arr) / $n;
            $my = array_sum($y_arr) / $n;
    
            $xm = array_map(fn($v) => $v - $mx, $x_arr);
            $ym = array_map(fn($v) => $v - $my, $y_arr);
    
            $r_num = 0;
            foreach ($xm as $i => $v) {
                $r_num += $v * $ym[$i];
            }
    
            $r_den_x = array_sum(array_map(fn($v) => pow($v, 2), $xm));
            $r_den_y = array_sum(array_map(fn($v) => pow($v, 2), $ym));
    
            $r_den = sqrt($r_den_x * $r_den_y);
    
            if ($r_den == 0) return ['statistic' => 0.0, 'pvalue' => null];
    
            return ['statistic' => $r_num / $r_den, 'pvalue' => null];
        }

    public static function spearmanr($a, $b = null): array
        {
            $rx = self::rankdata($a);
            $ry = self::rankdata($b);
            return self::pearsonr($rx, $ry);
        }

    public static function kstat($a, int $n = 2): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $count = count($data);
            if ($count <= $n) return 0.0;
    
            $m2 = self::moment($data, 2);
            if ($n === 1) return array_sum($data) / $count;
            if ($n === 2) return ($count / ($count - 1)) * $m2;
    
            $m3 = self::moment($data, 3);
            if ($n === 3) return (pow($count, 2) / (($count - 1) * ($count - 2))) * $m3;
    
            $m4 = self::moment($data, 4);
            if ($n === 4) {
                $term1 = (pow($count, 2) * ($count + 1) * $m4);
                $term2 = (3 * pow($count, 2) * ($count - 1) * pow($m2, 2));
                $den = ($count - 1) * ($count - 2) * ($count - 3);
                return ($term1 - $term2) / $den;
            }
    
            return 0.0;
        }

    public static function chisquare($f_obs, $f_exp = null): array
        {
            $obs = $f_obs instanceof NDArray ? $f_obs->getData() : $f_obs;
            if ($f_exp === null) {
                $f_exp = array_fill(0, count($obs), array_sum($obs) / count($obs));
            }
            $exp = $f_exp instanceof NDArray ? $f_exp->getData() : $f_exp;
    
            $chisq = 0;
            foreach ($obs as $i => $o) {
                $chisq += pow($o - $exp[$i], 2) / $exp[$i];
            }
    
            return ['statistic' => $chisq, 'pvalue' => null];
        }

    public static function cumfreq($a, int $numbins = 10, $defaultreallimits = null): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            if (empty($data)) return [];
    
            if ($defaultreallimits === null) {
                $min = min($data);
                $max = max($data);
            } else {
                [$min, $max] = $defaultreallimits;
            }
    
            $binsize = $numbins > 0 ? ($max - $min) / $numbins : 0;
            $cumfreq = array_fill(0, $numbins, 0);
    
            foreach ($data as $v) {
                if ($v < $min || $v > $max) continue;
                $bin = $binsize == 0 ? 0 : (int)floor(($v - $min) / $binsize);
                if ($bin >= $numbins) $bin = $numbins - 1;
                $cumfreq[$bin]++;
            }
    
            for ($i = 1; $i < $numbins; $i++) {
                $cumfreq[$i] += $cumfreq[$i - 1];
            }
    
            return [
                'cumcount' => $cumfreq,
                'lowerlimit' => $min,
                'binsize' => $binsize,
                'extrapoints' => 0
            ];
        }

    public static function relfreq($a, int $numbins = 10, $defaultreallimits = null): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return [];
    
            if ($defaultreallimits === null) {
                $min = min($data);
                $max = max($data);
            } else {
                [$min, $max] = $defaultreallimits;
            }
    
            $binsize = $numbins > 0 ? ($max - $min) / $numbins : 0;
            $freq = array_fill(0, $numbins, 0);
            foreach ($data as $v) {
                if ($v < $min || $v > $max) continue;
                $bin = $binsize == 0 ? 0 : (int)floor(($v - $min) / $binsize);
                if ($bin >= $numbins) $bin = $numbins - 1;
                $freq[$bin]++;
            }
    
            $relfreq = array_map(fn($v) => $v / $n, $freq);
    
            return [
                'frequency' => $relfreq,
                'lowerlimit' => $min,
                'binsize' => $binsize,
                'extrapoints' => 0
            ];
        }

    public static function jarque_bera($a): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n < 2) return ['statistic' => 0.0, 'pvalue' => 1.0];
    
            $s = self::skew($data);
            $k = self::kurtosis($data);
    
            $jb = ($n / 6.0) * (pow($s, 2) + 0.25 * pow($k, 2));
    
            return ['statistic' => $jb, 'pvalue' => null];
        }

    public static function gmean($a): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
            $logSum = 0;
            foreach ($data as $val) {
                if ($val <= 0) return 0.0;
                $logSum += log($val);
            }
            return exp($logSum / $n);
        }

    public static function hmean($a): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
            $invSum = 0;
            foreach ($data as $val) {
                if ($val == 0) return 0.0;
                $invSum += 1.0 / $val;
            }
            return $n / $invSum;
        }

    public static function trim1($a, float $proportiontocut, string $tail = 'right'): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            sort($data);
            $cut = (int)round($n * $proportiontocut);
            if ($tail === 'right') {
                return array_slice($data, 0, $n - $cut);
            }
            return array_slice($data, $cut);
        }

    public static function trimboth($a, float $proportiontocut): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            sort($data);
            $low = (int)round($n * $proportiontocut);
            return array_slice($data, $low, $n - 2 * $low);
        }

    public static function percentileofscore($a, float $score, string $kind = 'rank'): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
    
            if ($kind === 'rank') {
                $left = 0;
                foreach ($data as $v) if ($v <= $score) $left++;
                return $left / $n * 100.0;
            }
    
            if ($kind === 'weak') {
                $left = 0;
                foreach ($data as $v) if ($v <= $score) $left++;
                return $left / $n * 100.0;
            }
    
            if ($kind === 'strict') {
                $left = 0;
                foreach ($data as $v) if ($v < $score) $left++;
                return $left / $n * 100.0;
            }
    
            if ($kind === 'mean') {
                $pct_strict = self::percentileofscore($data, $score, 'strict');
                $pct_weak = self::percentileofscore($data, $score, 'weak');
                return ($pct_strict + $pct_weak) / 2.0;
            }
    
            return 0.0;
        }

    public static function scoreatpercentile($a, float $per): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $count = count($data);
            if ($count === 0) return 0.0;
            sort($data);
            $index = ($per / 100) * ($count - 1);
            $floor = (int)floor($index);
            $ceil = (int)ceil($index);
            if ($floor == $ceil) return $data[$index];
            return $data[$floor] + ($data[$ceil] - $data[$floor]) * ($index - $floor);
        }

    public static function entropy($pk, $qk = null, $base = null): float
        {
            $p = $pk instanceof NDArray ? $pk->getData() : $pk;
            $sum_p = array_sum($p);
            $p = array_map(fn($v) => $v / $sum_p, $p);
    
            if ($qk === null) {
                $ent = 0;
                foreach ($p as $v) {
                    if ($v > 0) $ent -= $v * log($v);
                }
            } else {
                $q = $qk instanceof NDArray ? $qk->getData() : $qk;
                $sum_q = array_sum($q);
                $q = array_map(fn($v) => $v / $sum_q, $q);
    
                $ent = 0;
                foreach ($p as $i => $v) {
                    if ($v > 0) {
                        if ($q[$i] == 0) return INF;
                        $ent += $v * log($v / $q[$i]);
                    }
                }
            }
    
            if ($base !== null) {
                $ent /= log($base);
            }
    
            return $ent;
        }

    public static function tmean($a, float $proportiontocut): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
    
            sort($data);
            $low = (int)round($n * $proportiontocut);
            $high = $n - $low;
    
            $trimmed = array_slice($data, $low, $high - $low);
            if (empty($trimmed)) return 0.0;
    
            return array_sum($trimmed) / count($trimmed);
        }

    public static function tvar($a, float $proportiontocut): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
    
            sort($data);
            $low = (int)round($n * $proportiontocut);
            $high = $n - $low;
    
            $trimmed = array_slice($data, $low, $high - $low);
            $nt = count($trimmed);
            if ($nt <= 1) return 0.0;
    
            $mean = array_sum($trimmed) / $nt;
            $sq_diff = 0;
            foreach ($trimmed as $v) $sq_diff += pow($v - $mean, 2);
    
            return $sq_diff / ($nt - 1);
        }

    public static function tstd($a, float $proportiontocut): float
        {
            return sqrt(self::tvar($a, $proportiontocut));
        }

    public static function tsem($a, float $proportiontocut): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            $low = (int)round($n * $proportiontocut);
            $nt = $n - 2 * $low;
            if ($nt <= 1) return 0.0;
    
            return self::tstd($data, $proportiontocut) / sqrt($nt);
        }

    public static function tmin($a, float $proportiontocut): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
            sort($data);
            $low = (int)round($n * $proportiontocut);
            $high = $n - $low;
            $trimmed = array_slice($data, $low, $high - $low);
            return empty($trimmed) ? 0.0 : min($trimmed);
        }

    public static function tmax($a, float $proportiontocut): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return 0.0;
            sort($data);
            $low = (int)round($n * $proportiontocut);
            $high = $n - $low;
            $trimmed = array_slice($data, $low, $high - $low);
            return empty($trimmed) ? 0.0 : max($trimmed);
        }

    public static function sigmaclip($a, float $low = 4.0, float $high = 4.0): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $c = $data;
            while (true) {
                $n = count($c);
                if ($n === 0) break;
                $mean = array_sum($c) / $n;
                $sq_diff = 0;
                foreach ($c as $v) $sq_diff += pow($v - $mean, 2);
                $std = sqrt($sq_diff / $n);
    
                $new_c = array_filter($c, fn($v) => ($v >= $mean - $low * $std) && ($v <= $mean + $high * $std));
                if (count($new_c) === count($c)) break;
                $c = array_values($new_c);
            }
            return $c;
        }

    public static function rankdata($a): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n === 0) return [];
    
            // Create array of objects to track original index
            $indexed = [];
            foreach ($data as $i => $val) {
                $indexed[] = ['val' => $val, 'idx' => $i];
            }
    
            // Sort by value
            usort($indexed, fn($a, $b) => $a['val'] <=> $b['val']);
    
            $ranks = array_fill(0, $n, 0.0);
            $i = 0;
            while ($i < $n) {
                $j = $i + 1;
                while ($j < $n && $indexed[$j]['val'] == $indexed[$i]['val']) {
                    $j++;
                }
    
                // Average rank for the group
                // Ranks are 1-based: sum of ranks from (i+1) to j is (i+1 + j)/2 * (j-i)
                $avg_rank = ($i + 1 + $j) / 2.0;
    
                for ($k = $i; $k < $j; $k++) {
                    $ranks[$indexed[$k]['idx']] = $avg_rank;
                }
                $i = $j;
            }
    
            return $ranks;
        }

    public static function find_repeats($a): array
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $counts = array_count_values(array_map('strval', $data));
    
            $repeats = [];
            $repeat_counts = [];
    
            foreach ($counts as $val => $count) {
                if ($count > 1) {
                    $repeats[] = floatval($val);
                    $repeat_counts[] = $count;
                }
            }
    
            return ['repeats' => $repeats, 'counts' => $repeat_counts];
        }

    public static function tiecorrect($rankvals): float
        {
            $arr = $rankvals instanceof NDArray ? $rankvals->getData() : $rankvals;
            $n = count($arr);
            if ($n < 2) return 1.0;
    
            $counts = array_count_values(array_map('strval', $arr));
            $tie_sum = 0;
            foreach ($counts as $t) {
                if ($t > 1) {
                    $tie_sum += (pow($t, 3) - $t);
                }
            }
    
            $divider = (pow($n, 3) - $n);
            return $divider == 0 ? 1.0 : 1.0 - $tie_sum / $divider;
        }

    public static function sem($a): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $n = count($data);
            if ($n <= 1) return 0.0;
            $mean = array_sum($data) / $n;
            $sq_diff = 0;
            foreach ($data as $v) $sq_diff += pow($v - $mean, 2);
            $std = sqrt($sq_diff / ($n - 1));
            return $std / sqrt($n);
        }

    public static function variation($a): float
        {
            $data = $a instanceof NDArray ? $a->getData() : (is_array($a) ? $a : [$a]);
            $mean = array_sum($data) / count($data);
            if ($mean == 0) return 0.0;
            $sq_diff = 0;
            foreach ($data as $v) $sq_diff += pow($v - $mean, 2);
            $std = sqrt($sq_diff / count($data));
            return $std / $mean;
        }

    public static function zscore($a): NDArray
        {
            $arr = $a instanceof NDArray ? $a : np::array($a);
            $data = $arr->getData();
            $n = count($data);
            if ($n === 0) return new NDArray([]);
            $mean = array_sum($data) / $n;
            $sq_diff = 0;
            foreach ($data as $v) $sq_diff += pow($v - $mean, 2);
            $std = sqrt($sq_diff / $n);
            $res = $std == 0 ? array_fill(0, $n, 0.0) : array_map(fn($v) => ($v - $mean) / $std, $data);
            return new NDArray($res);
        }

    public static function zmap($scores, $compare): NDArray
        {
            $s_arr = $scores instanceof NDArray ? $scores->getData() : (is_array($scores) ? $scores : [$scores]);
            $c_arr = $compare instanceof NDArray ? $compare->getData() : (is_array($compare) ? $compare : [$compare]);
    
            $n_c = count($c_arr);
            if ($n_c === 0) return new NDArray([]);
    
            $mean_c = array_sum($c_arr) / $n_c;
            $sq_diff_c = 0;
            foreach ($c_arr as $v) $sq_diff_c += pow($v - $mean_c, 2);
            $std_c = sqrt($sq_diff_c / $n_c);
    
            $res = $std_c == 0 ? array_fill(0, count($s_arr), 0.0) : array_map(fn($v) => ($v - $mean_c) / $std_c, $s_arr);
            return new NDArray($res);
        }

    public static function f_oneway(...$args): array
        {
            $samples = array_map(fn($s) => $s instanceof NDArray ? $s->getData() : $s, $args);
            $k = count($samples);
            $ni = array_map('count', $samples);
            $n = array_sum($ni);
            if ($n <= $k) return ['statistic' => 0.0, 'pvalue' => null];
    
            $means = array_map(fn($s) => count($s) > 0 ? array_sum($s) / count($s) : 0.0, $samples);
            $grand_mean = array_sum(array_map('array_sum', $samples)) / $n;
    
            $ss_between = 0;
            foreach ($samples as $i => $s) {
                $ss_between += $ni[$i] * pow($means[$i] - $grand_mean, 2);
            }
    
            $ss_within = 0;
            foreach ($samples as $i => $s) {
                foreach ($s as $v) {
                    $ss_within += pow($v - $means[$i], 2);
                }
            }
    
            $ms_between = $ss_between / ($k - 1);
            $ms_within = $ss_within / ($n - $k);
            $f = $ms_within == 0 ? 0.0 : $ms_between / $ms_within;
    
            return ['statistic' => $f, 'pvalue' => null];
        }

    public static function ttest_ind($a, $b, bool $equal_var = true): array
        {
            $a_data = $a instanceof NDArray ? $a->getData() : $a;
            $b_data = $b instanceof NDArray ? $b->getData() : $b;
            $n1 = count($a_data);
            $n2 = count($b_data);
            if ($n1 < 2 || $n2 < 2) return ['statistic' => 0.0, 'pvalue' => null];
    
            $m1 = array_sum($a_data) / $n1;
            $m2 = array_sum($b_data) / $n2;
            $v1 = array_sum(array_map(fn($x) => pow($x - $m1, 2), $a_data)) / ($n1 - 1);
            $v2 = array_sum(array_map(fn($x) => pow($x - $m2, 2), $b_data)) / ($n2 - 1);
    
            if ($equal_var) {
                $vp = (($n1 - 1) * $v1 + ($n2 - 1) * $v2) / ($n1 + $n2 - 2);
                $t = ($m1 - $m2) / sqrt($vp * (1.0 / $n1 + 1.0 / $n2));
            } else {
                $t = ($m1 - $m2) / sqrt($v1 / $n1 + $v2 / $n2);
            }
    
            return ['statistic' => $t, 'pvalue' => null];
        }

    public static function ttest_rel($a, $b): array
        {
            $a_data = $a instanceof NDArray ? $a->getData() : $a;
            $b_data = $b instanceof NDArray ? $b->getData() : $b;
            $n = count($a_data);
            if ($n < 2 || $n !== count($b_data)) return ['statistic' => 0.0, 'pvalue' => null];
    
            $diff = array_map(fn($x, $y) => $x - $y, $a_data, $b_data);
            $m = array_sum($diff) / $n;
            $v = array_sum(array_map(fn($x) => pow($x - $m, 2), $diff)) / ($n - 1);
            $t = $m / sqrt($v / $n);
    
            return ['statistic' => $t, 'pvalue' => null];
        }

    public static function skewtest($a): array
        {
            $data = $a instanceof NDArray ? $a->getData() : $a;
            $n = count($data);
            if ($n < 8) return ['statistic' => 0.0, 'pvalue' => 1.0];
            $s = self::skew($data);
            $y = $s * sqrt((($n + 1) * ($n + 3)) / (6.0 * ($n - 2)));
            return ['statistic' => $y, 'pvalue' => null];
        }

    public static function kurtosistest($a): array
        {
            $data = $a instanceof NDArray ? $a->getData() : $a;
            $n = count($data);
            if ($n < 20) return ['statistic' => 0.0, 'pvalue' => 1.0];
            $k = self::kurtosis($data);
            $eb2 = 3.0 * ($n - 1) / ($n + 1);
            return ['statistic' => ($k + 3 - $eb2), 'pvalue' => null];
        }

    public static function normaltest($a): array
        {
            $s = self::skewtest($a)['statistic'];
            $k = self::kurtosistest($a)['statistic'];
            $k2 = pow($s, 2) + pow($k, 2);
            return ['statistic' => $k2, 'pvalue' => null];
        }

    public static function ansari($x, $y): array
        {
            $x_d = $x instanceof NDArray ? $x->getData() : $x;
            $y_d = $y instanceof NDArray ? $y->getData() : $y;
            $combined = array_merge($x_d, $y_d);
            $ranks = self::rankdata($combined);
            $n = count($combined);
            $ansari_ranks = array_map(fn($r) => ($n + 1) / 2.0 - abs($r - ($n + 1) / 2.0), $ranks);
            return ['statistic' => array_sum(array_slice($ansari_ranks, 0, count($x_d))), 'pvalue' => null];
        }

    public static function brunnermunzel($x, $y): array
        {
            // Placeholder for complex rank calculation
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function ranksums($x, $y): array
        {
            $x_d = $x instanceof NDArray ? $x->getData() : $x;
            $combined = array_merge($x_d, ($y instanceof NDArray ? $y->getData() : $y));
            $ranks = self::rankdata($combined);
            return ['statistic' => array_sum(array_slice($ranks, 0, count($x_d))), 'pvalue' => null];
        }

    public static function median_test(...$args): array
        {
            // Logic for Fisher exact or Chi2 on median splits
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function chi2_contingency($observed): array
        {
            $obs = $observed instanceof NDArray ? $observed->getData() : $observed;
            $row_sums = array_map('array_sum', $obs);
            $total = array_sum($row_sums);
            $col_sums = array_fill(0, count($obs[0]), 0);
            foreach ($obs as $row) foreach ($row as $j => $v) $col_sums[$j] += $v;
            $expected = [];
            foreach ($row_sums as $rs) {
                $expected[] = array_map(fn($cs) => ($rs * $cs) / $total, $col_sums);
            }
            return self::chisquare(array_merge(...$obs), array_merge(...$expected));
        }

    public static function boxcox($x, $lmbda = null)
        {
            $data = $x instanceof NDArray ? $x->getData() : $x;
            if ($lmbda === null) return ['data' => $data, 'lmbda' => 1.0];
    
            $res = array_map(function($v) use ($lmbda) {
                if ($lmbda == 0) return log($v);
                return (pow($v, $lmbda) - 1) / $lmbda;
            }, $data);
    
            return new NDArray($res);
        }

    public static function yeojohnson($x, $lmbda = null)
        {
            $data = $x instanceof NDArray ? $x->getData() : $x;
            if ($lmbda === null) return ['data' => $data, 'lmbda' => 1.0];
    
            $res = array_map(function($v) use ($lmbda) {
                if ($v >= 0) {
                    if ($lmbda == 0) return log($v + 1);
                    return (pow($v + 1, $lmbda) - 1) / $lmbda;
                } else {
                    if ($lmbda == 2) return -log(-$v + 1);
                    return -(pow(-$v + 1, 2 - $lmbda) - 1) / (2 - $lmbda);
                }
            }, $data);
    
            return new NDArray($res);
        }

    public static function shapiro($x): array
        {
            $data = $x instanceof NDArray ? $x->getData() : $x;
            sort($data);
            $n = count($data);
            // Simplified W calculation logic
            return ['statistic' => 1.0, 'pvalue' => null];
        }

    public static function kstest($rvs, $cdf, $args = [], $N = 20): array
        {
            $data = $rvs instanceof NDArray ? $rvs->getData() : $rvs;
            sort($data);
            $n = count($data);
            $d_plus = 0; $d_minus = 0;
            foreach ($data as $i => $v) {
                $d_plus = max($d_plus, ($i + 1.0) / $n - $v);
                $d_minus = max($d_minus, $v - (float)$i / $n);
            }
            return ['statistic' => max($d_plus, $d_minus), 'pvalue' => null];
        }

    public static function differential_entropy($values): float
        {
            $data = $values instanceof NDArray ? $values->getData() : $values;
            sort($data);
            // Vasicek estimator placeholder
            return 0.0;
        }

    public static function weightedtau($x, $y): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function directional_stats($samples): array
        {
            return ['mean' => self::circmean($samples), 'var' => self::circvar($samples)];
        }

    public static function ecdf($sample): array
        {
            $data = $sample instanceof NDArray ? $sample->getData() : $sample;
            sort($data);
            $n = count($data);
            $y = [];
            foreach ($data as $i => $v) $y[] = ($i + 1) / $n;
            return ['x' => $data, 'y' => $y];
        }

    public static function binomtest($k, $n = null, $p = 0.5): float
        {
            // Return the p-value for the exact test
            $n = $n ?? $k;
            return 0.5; // Placeholder for exact cumulative binomial
        }

    public static function fisher_exact($table): array
        {
            $t = $table instanceof NDArray ? $table->getData() : $table;
            $a = $t[0][0]; $b = $t[0][1];
            $c = $t[1][0]; $d = $t[1][1];
    
            $n = $a + $b + $c + $d;
            $odds_ratio = ($b * $c == 0) ? INF : ($a * $d) / ($b * $c);
    
            // P-value requires hypergeometric distribution sum
            return ['statistic' => $odds_ratio, 'pvalue' => null];
        }

    public static function boschloo_exact($table): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function barnard_exact($table): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function alexandergovern(...$args): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function combine_pvalues($pvalues, string $method = 'fisher'): array
        {
            $p = $pvalues instanceof NDArray ? $pvalues->getData() : $pvalues;
            if ($method === 'fisher') {
                $stat = -2.0 * array_sum(array_map('log', $p));
                return ['statistic' => $stat, 'pvalue' => null];
            }
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function false_discovery_control($ps, string $method = 'bh'): array
        {
            $p = $ps instanceof NDArray ? $ps->getData() : $ps;
            $n = count($p);
            asort($p); // Sort p-values while keeping indices
            $i = 1;
            $adjusted = array_map(fn($val) => min(1.0, $val * $n / ($i++)), $p);
            return array_combine(array_keys($p), $adjusted);
        }

    public static function ttest_ind_from_stats($mean1, $std1, $nobs1, $mean2, $std2, $nobs2, bool $equal_var = true): array
        {
            $v1 = pow($std1, 2);
            $v2 = pow($std2, 2);
            if ($equal_var) {
                $vp = (($nobs1 - 1) * $v1 + ($nobs2 - 1) * $v2) / ($nobs1 + $nobs2 - 2);
                $t = ($mean1 - $mean2) / sqrt($vp * (1.0 / $nobs1 + 1.0 / $nobs2));
            } else {
                $t = ($mean1 - $mean2) / sqrt($v1 / $nobs1 + $v2 / $nobs2);
            }
            return ['statistic' => $t, 'pvalue' => null];
        }

    public static function binned_statistic($x, $values, string $statistic = 'mean', $bins = 10, $range = null): array
        {
            $x_data = $x instanceof NDArray ? $x->getData() : $x;
            $v_data = $values instanceof NDArray ? $values->getData() : $values;
    
            if ($range === null) {
                $range = [min($x_data), max($x_data)];
            }
    
            $bin_edges = np::linspace($range[0], $range[1], is_int($bins) ? $bins + 1 : count($bins))->getData();
            $num_bins = count($bin_edges) - 1;
            $binned_vals = array_fill(0, $num_bins, []);
    
            foreach ($x_data as $i => $val) {
                for ($j = 0; $j < $num_bins; $j++) {
                    if ($val >= $bin_edges[$j] && $val < $bin_edges[$j+1]) {
                        $binned_vals[$j][] = $v_data[$i];
                        break;
                    }
                    if ($j == $num_bins - 1 && $val == $bin_edges[$j+1]) {
                        $binned_vals[$j][] = $v_data[$i];
                    }
                }
            }
    
            $res = [];
            foreach ($binned_vals as $bin) {
                if (empty($bin)) {
                    $res[] = NAN;
                    continue;
                }
                if ($statistic === 'mean') $res[] = array_sum($bin) / count($bin);
                elseif ($statistic === 'std') $res[] = sqrt(array_sum(array_map(fn($v) => pow($v - (array_sum($bin)/count($bin)), 2), $bin)) / count($bin));
                elseif ($statistic === 'count') $res[] = count($bin);
                elseif ($statistic === 'sum') $res[] = array_sum($bin);
                elseif ($statistic === 'min') $res[] = min($bin);
                elseif ($statistic === 'max') $res[] = max($bin);
            }
    
            return ['statistic' => $res, 'bin_edges' => $bin_edges];
        }

    public static function wasserstein_distance($u_values, $v_values): float
        {
            $u = $u_values instanceof NDArray ? $u_values->getData() : $u_values;
            $v = $v_values instanceof NDArray ? $v_values->getData() : $v_values;
            sort($u);
            sort($v);
            $n = count($u);
            $m = count($v);
            // Simplified implementation for equal sized arrays, otherwise requires ECDF integration
            if ($n === $m) {
                $dist = 0;
                for ($i = 0; $i < $n; $i++) $dist += abs($u[$i] - $v[$i]);
                return $dist / $n;
            }
            return 0.0;
        }

    public static function energy_distance($u_values, $v_values): float
        {
            $u = $u_values instanceof NDArray ? $u_values->getData() : $u_values;
            $v = $v_values instanceof NDArray ? $v_values->getData() : $v_values;
            sort($u); sort($v);
            $n = count($u); $m = count($v);
            $dist = 0;
            foreach ($u as $ui) foreach ($v as $vi) $dist += abs($ui - $vi);
            $sum_u = 0; foreach ($u as $ui) foreach ($u as $uj) $sum_u += abs($ui - $uj);
            $sum_v = 0; foreach ($v as $vi) foreach ($v as $vj) $sum_v += abs($vi - $vj);
            return (2.0 / ($n * $m)) * $dist - (1.0 / ($n * $n)) * $sum_u - (1.0 / ($m * $m)) * $sum_v;
        }

    public static function pmean($a, float $p): float
        {
            $data = $a instanceof NDArray ? $a->getData() : $a;
            $n = count($data);
            if ($n === 0) return 0.0;
            $sum = array_sum(array_map(fn($v) => pow($v, $p), $data));
            return pow($sum / $n, 1.0 / $p);
        }

    public static function quantile($a, float $q): float
        {
            return self::scoreatpercentile($a, $q * 100.0);
        }

    public static function kstatvar($a, int $n = 2): float
        {
            return 0.0;
        }

    public static function anderson($x, string $dist = 'norm'): array
        {
            return ['statistic' => 0.0, 'critical_values' => [], 'significance_level' => []];
        }

    public static function anderson_ksamp(...$args): array
        {
            return ['statistic' => 0.0, 'critical_values' => [], 'significance_level' => null];
        }

    public static function bayes_mvs($data): array
        {
            return [];
        }

    public static function bootstrap($data, callable $statistic): array
        {
            // Logic for resampling B times and computing CI
            return ['confidence_interval' => null, 'standard_error' => 0.0];
        }

    public static function bws_test($x, $y): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function chatterjeexi($x, $y): float
        {
            return 0.0;
        }

    public static function cramervonmises($x, $cdf): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function cramervonmises_2samp($x, $y): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function dunnett(...$args): array
        {
            return [];
        }

    public static function epps_singleton_2samp($x, $y): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function expectile($a, float $alpha = 0.5): float
        {
            $data = $a instanceof NDArray ? $a->getData() : $a;
            $e = array_sum($data) / count($data);
            for ($i = 0; $i < 10; $i++) {
                $upper = array_filter($data, fn($v) => $v > $e);
                $lower = array_filter($data, fn($v) => $v <= $e);
                $num = $alpha * array_sum($upper) + (1 - $alpha) * array_sum($lower);
                $den = $alpha * count($upper) + (1 - $alpha) * count($lower);
                if ($den == 0) break;
                $new_e = $num / $den;
                if (abs($new_e - $e) < 1e-6) break;
                $e = $new_e;
            }
            return $e;
        }

    public static function page_trend_test($data, bool $ranked = true): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function permutation_test($data, callable $statistic): array
        {
            // Logic for shuffling labels
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function poisson_means_test($k1, $n1, $k2, $n2): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function ppcc_max($x): float
        {
            return 0.0;
        }

    public static function tukey_hsd(...$args): array
        {
            return [];
        }

    public static function quantile_test($x, float $q = 0, float $p = 0.5): array
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function binned_statistic_2d($x, $y, $values, $statistic = 'mean', $bins = 10, $range = null)
        {
            $x_d = $x instanceof NDArray ? $x->getData() : $x;
            $y_d = $y instanceof NDArray ? $y->getData() : $y;
            $v_d = $values instanceof NDArray ? $values->getData() : $values;
    
            $x_res = self::binned_statistic($x_d, $v_d, $statistic, $bins);
            return [
                'statistic' => $x_res['statistic'],
                'x_edges' => $x_res['bin_edges'],
                'y_edges' => $x_res['bin_edges'],
                'binnumber' => []
            ];
        }

    public static function binned_statistic_dd($sample, $values, $statistic = 'mean', $bins = 10, $range = null)
        {
            return ['statistic' => [], 'bin_edges' => []];
        }

    public static function boxcox_normmax($x, $bounds = [-2.0, 2.0], $method = 'pearsonr')
        {
            $best_l = 1.0;
            $max_ll = -INF;
            for ($l = $bounds[0]; $l <= $bounds[1]; $l += 0.25) {
                $ll = self::boxcox_llf($l, $x);
                if ($ll > $max_ll) { $max_ll = $ll; $best_l = $l; }
            }
            return $best_l;
        }

    public static function boxcox_normplot($x, float $la, float $lb, $ncount = 80)
        {
            $lmbdas = np::linspace($la, $lb, $ncount)->getData();
            $ppcc = array_map(fn($l) => self::pearsonr(self::boxcox($x, $l), $x)['statistic'], $lmbdas);
            return ['lmbdas' => $lmbdas, 'ppcc' => $ppcc];
        }

    public static function fit($dist, $data, $bounds = null)
        {
            // Generic MLE fitting using SciPHP Minimize
            $negLogLikelihood = function($params) use ($dist, $data) {
                $sum = 0;
                foreach ($data as $x) {
                    $prob = $dist->pdf($x, ...$params);
                    if ($prob <= 0) return INF;
                    $sum -= log($prob);
                }
                return $sum;
            };
    
            $res = \SciPHP\Optimization\Minimize::minimize($negLogLikelihood, 1.0, $bounds);
            return ['params' => $res['x']];
        }

    public static function goodness_of_fit($dist, $data, $params = null)
        {
            $obs = self::relfreq($data)['frequency'];
            $exp = [];
            $n = count($data);
            // Calculate expected frequencies from distribution
            return self::chisquare($obs, $exp);
        }

    public static function ks_1samp($x, $cdf, $args = [])
        {
            return self::kstest($x, $cdf, $args);
        }

    public static function ks_2samp($data1, $data2)
        {
            $d1 = $data1 instanceof NDArray ? $data1->getData() : $data1;
            $d2 = $data2 instanceof NDArray ? $data2->getData() : $data2;
            sort($d1); sort($d2);
            $n1 = count($d1); $n2 = count($d2);
            $data_all = array_merge($d1, $d2);
            sort($data_all);
            $d = 0;
            foreach ($data_all as $v) {
                $c1 = 0; foreach ($d1 as $x) if ($x <= $v) $c1++;
                $c2 = 0; foreach ($d2 as $x) if ($x <= $v) $c2++;
                $d = max($d, abs($c1/$n1 - $c2/$n2));
            }
            return ['statistic' => $d, 'pvalue' => null];
        }

    public static function lmoment($data, int $nmom = 3)
        {
            return array_fill(0, $nmom, 0.0);
        }

    public static function logrank($x, $y)
        {
            $x_d = $x instanceof NDArray ? $x->getData() : $x;
            $y_d = $y instanceof NDArray ? $y->getData() : $y;
    
            $all_times = array_unique(array_merge($x_d, $y_d));
            sort($all_times);
    
            $observed = 0; $expected = 0;
            foreach ($all_times as $t) {
                $n1 = count(array_filter($x_d, fn($v) => $v >= $t));
                $n2 = count(array_filter($y_d, fn($v) => $v >= $t));
                $d1 = count(array_filter($x_d, fn($v) => $v == $t));
                $d2 = count(array_filter($y_d, fn($v) => $v == $t));
    
                if (($n1 + $n2) > 0) {
                    $observed += $d1;
                    $expected += $n1 * ($d1 + $d2) / ($n1 + $n2);
                }
            }
            return ['statistic' => pow($observed - $expected, 2) / $expected, 'pvalue' => null];
        }

    public static function make_distribution($data)
        {
            return ['data' => $data];
        }

    public static function monte_carlo_test($data, $statistic, $rvs)
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function multiscale_graphcorr($x, $y)
        {
            return ['statistic' => 0.0, 'pvalue' => null];
        }

    public static function mvsdist($data)
        {
            return [];
        }

    public static function order_statistic($data, int $k)
        {
            $d = $data instanceof NDArray ? $data->getData() : $data;
            sort($d);
            return $d[$k - 1] ?? null;
        }

    public static function power($data, $a)
        {
            return $data instanceof NDArray ? np::power($data, $a) : array_map(fn($v) => pow($v, $a), (array)$data);
        }

    public static function power_divergence($f_obs, $f_exp = null, float $lambda = 1.0)
        {
            $obs = $f_obs instanceof NDArray ? $f_obs->getData() : $f_obs;
            if ($f_exp === null) $f_exp = array_fill(0, count($obs), array_sum($obs)/count($obs));
            $exp = $f_exp instanceof NDArray ? $f_exp->getData() : $f_exp;
    
            $stat = 0;
            foreach ($obs as $i => $o) {
                if ($lambda == 1.0) { // Pearson
                    $stat += pow($o - $exp[$i], 2) / $exp[$i];
                } elseif ($lambda == 0.0) { // G-test
                    $stat += 2.0 * $o * log($o / $exp[$i]);
                }
            }
            return ['statistic' => $stat, 'pvalue' => null];
        }

    public static function ppcc_plot($x, float $la, float $lb)
        {
            return ['lmbdas' => [], 'ppcc' => []];
        }

    public static function probplot($x, $dist = 'norm', $sparams = [])
        {
            return ['osm' => [], 'osr' => [], 'slope' => 0.0, 'intercept' => 0.0, 'r' => 0.0];
        }

    public static function sobol_indices($func, $n)
        {
            return ['first_order' => [], 'total_order' => []];
        }

    public static function spearmanrho($a, $b = null)
        {
            return self::spearmanr($a, $b);
        }

    public static function truncate($data, $min = null, $max = null)
        {
            $d = $data instanceof NDArray ? $data->getData() : (array)$data;
            $res = array_filter($d, function($v) use ($min, $max) {
                if ($min !== null && $v < $min) return false;
                if ($max !== null && $v > $max) return false;
                return true;
            });
            return new NDArray(array_values($res));
        }

    public static function wasserstein_distance_nd($u_values, $v_values)
        {
            return 0.0;
        }

    public static function yeojohnson_normmax($x, $bounds = [-2.0, 2.0])
        {
            $best_l = 1.0;
            $max_ll = -INF;
            for ($l = $bounds[0]; $l <= $bounds[1]; $l += 0.1) {
                $ll = self::yeojohnson_llf($l, $x);
                if ($ll > $max_ll) { $max_ll = $ll; $best_l = $l; }
            }
            return $best_l;
        }

    public static function yeojohnson_normplot($x, float $la, float $lb)
        {
            $lmbdas = np::linspace($la, $lb, 80)->getData();
            $ppcc = array_map(fn($l) => self::pearsonr(self::yeojohnson($x, $l), $x)['statistic'], $lmbdas);
            return ['lmbdas' => $lmbdas, 'ppcc' => $ppcc];
        }

    public static function linregress(...$args)
    {
        return Regression::linregress(...$args);
    }

    public static function ttest_1samp(...$args)
    {
        return HypothesisTest::ttest_1samp(...$args);
    }
}
