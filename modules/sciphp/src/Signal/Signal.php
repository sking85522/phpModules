<?php

namespace SciPHP;

use SciPHP\Signal\Convolve as SignalConvolve;
use SciPHP\Signal\Filter as SignalFilter;
use SciPHP\Signal\Windows as SignalWindows;
use SciPHP\Signal\Resample as SignalResample;
use SciPHP\Signal\Spectral as SignalSpectral;
use SciPHP\Signal\STFT as SignalSTFT;
use SciPHP\Signal\Peaks as SignalPeaks;
use SciPHP\Signal\FFT as SignalFFT;
use SciPHP\Signal\Stubs as SignalStubs;
use SciPHP\Ndimage;

class Signal
{
    public static function abcd_normalize(...$args)
    {
        return null;
    }

    public static function argrelextrema(...$args)
    {
        $x = $args[0] ?? [];
        $order = (int)($args[2] ?? 1);
        $comp = $args[1] ?? 'greater';
        $cmp = is_callable($comp) ? $comp : (($comp === 'less') ? fn($a,$b)=>$a<$b : fn($a,$b)=>$a>$b);
        $idx = [];
        $n = count($x);
        for ($i = $order; $i < $n - $order; $i++) {
            $ok = true;
            for ($k = 1; $k <= $order; $k++) {
                if (!$cmp($x[$i], $x[$i - $k]) || !$cmp($x[$i], $x[$i + $k])) { $ok = false; break; }
            }
            if ($ok) $idx[] = $i;
        }
        return $idx;
    }

    public static function argrelmax(...$args)
    {
        return self::argrelextrema($args[0] ?? [], 'greater', $args[1] ?? 1);
    }

    public static function argrelmin(...$args)
    {
        return self::argrelextrema($args[0] ?? [], 'less', $args[1] ?? 1);
    }

    public static function band_stop_obj(...$args)
    {
        return null;
    }

    public static function bessel(...$args)
    {
        return null;
    }

    public static function besselap(...$args)
    {
        return null;
    }

    public static function bilinear(...$args)
    {
        return null;
    }

    public static function bilinear_zpk(...$args)
    {
        return null;
    }

    public static function bode(...$args)
    {
        return null;
    }

    public static function buttap(...$args)
    {
        return null;
    }

    public static function butter(...$args)
    {
        return null;
    }

    public static function buttord(...$args)
    {
        return null;
    }

    public static function cheb1ap(...$args)
    {
        return null;
    }

    public static function cheb1ord(...$args)
    {
        return null;
    }

    public static function cheb2ap(...$args)
    {
        return null;
    }

    public static function cheb2ord(...$args)
    {
        return null;
    }

    public static function cheby1(...$args)
    {
        return null;
    }

    public static function cheby2(...$args)
    {
        return null;
    }

    public static function check_COLA(...$args)
    {
        return null;
    }

    public static function check_NOLA(...$args)
    {
        return null;
    }

    public static function chirp(...$args)
    {
        return null;
    }

    public static function choose_conv_method(...$args)
    {
        return 'direct';
    }

    public static function closest_STFT_dual_window(...$args)
    {
        return null;
    }

    public static function coherence(...$args)
    {
        return null;
    }

    public static function cont2discrete(...$args)
    {
        return null;
    }

    public static function convolve(...$args)
    {
        return SignalConvolve::convolve(...$args);
    }

    public static function convolve2d(...$args)
    {
        $a = $args[0] ?? [];
        $b = $args[1] ?? [];
        $mode = $args[2] ?? 'full';
        return self::conv2d($a, $b, $mode, false);
    }

    public static function correlate(...$args)
    {
        return SignalConvolve::correlate(...$args);
    }

    public static function correlate2d(...$args)
    {
        $a = $args[0] ?? [];
        $b = $args[1] ?? [];
        $mode = $args[2] ?? 'full';
        return self::conv2d($a, $b, $mode, true);
    }

    public static function correlation_lags(...$args)
    {
        $n = (int)($args[0] ?? 0);
        $m = (int)($args[1] ?? 0);
        $mode = $args[2] ?? 'full';
        if ($mode === 'full') {
            return range(-$m + 1, $n - 1);
        }
        if ($mode === 'same') {
            $full = range(-$m + 1, $n - 1);
            $start = (int)floor((count($full) - max($n, $m)) / 2);
            return array_slice($full, $start, max($n, $m));
        }
        $start = 0;
        $end = $n - $m;
        return range($start, $end);
    }

    public static function csd(...$args)
    {
        return SignalStubs::csd(...$args);
    }

    public static function cspline1d(...$args)
    {
        return null;
    }

    public static function cspline1d_eval(...$args)
    {
        return null;
    }

    public static function cspline2d(...$args)
    {
        return null;
    }

    public static function czt(...$args)
    {
        return null;
    }

    public static function czt_points(...$args)
    {
        return null;
    }

    public static function dbode(...$args)
    {
        return null;
    }

    public static function decimate(...$args)
    {
        $x = $args[0] ?? [];
        $q = (int)($args[1] ?? 2);
        $out = [];
        for ($i = 0; $i < count($x); $i += $q) $out[] = $x[$i];
        return $out;
    }

    public static function deconvolve(...$args)
    {
        $x = $args[0] ?? [];
        $h = $args[1] ?? [];
        $nx = count($x); $nh = count($h);
        if ($nh == 0) return [[], $x];
        $y = array_fill(0, max(0, $nx - $nh + 1), 0.0);
        $r = $x;
        for ($i = 0; $i <= $nx - $nh; $i++) {
            $y[$i] = $r[$i] / $h[0];
            for ($j = 0; $j < $nh; $j++) {
                $r[$i + $j] -= $y[$i] * $h[$j];
            }
        }
        return [$y, $r];
    }

    public static function detrend(...$args)
    {
        $x = $args[0] ?? [];
        if (!is_array($x) || count($x) == 0) return $x;
        $mean = array_sum($x) / count($x);
        return array_map(fn($v) => $v - $mean, $x);
    }

    public static function dfreqresp(...$args)
    {
        return null;
    }

    public static function dimpulse(...$args)
    {
        return null;
    }

    public static function dlsim(...$args)
    {
        return null;
    }

    public static function dstep(...$args)
    {
        return null;
    }

    public static function ellip(...$args)
    {
        return null;
    }

    public static function ellipap(...$args)
    {
        return null;
    }

    public static function ellipord(...$args)
    {
        return null;
    }

    public static function envelope(...$args)
    {
        return null;
    }

    public static function fftconvolve(...$args)
    {
        return SignalStubs::fftconvolve(...$args);
    }

    public static function filtfilt(...$args)
    {
        return SignalFilter::filtfilt(...$args);
    }

    public static function find_peaks(...$args)
    {
        return SignalPeaks::find_peaks(...$args);
    }

    public static function find_peaks_cwt(...$args)
    {
        return SignalStubs::find_peaks_cwt(...$args);
    }

    public static function findfreqs(...$args)
    {
        return null;
    }

    public static function firls(...$args)
    {
        return null;
    }

    public static function firwin(...$args)
    {
        return null;
    }

    public static function firwin2(...$args)
    {
        return null;
    }

    public static function firwin_2d(...$args)
    {
        return null;
    }

    public static function freqresp(...$args)
    {
        return null;
    }

    public static function freqs(...$args)
    {
        return null;
    }

    public static function freqs_zpk(...$args)
    {
        return null;
    }

    public static function freqz(...$args)
    {
        return null;
    }

    public static function freqz_sos(...$args)
    {
        return null;
    }

    public static function freqz_zpk(...$args)
    {
        return null;
    }

    public static function gammatone(...$args)
    {
        return null;
    }

    public static function gauss_spline(...$args)
    {
        return null;
    }

    public static function gausspulse(...$args)
    {
        return null;
    }

    public static function get_window(...$args)
    {
        $win = $args[0] ?? 'hann';
        $M = $args[1] ?? 0;
        $beta = $args[2] ?? 14.0;
        $w = strtolower((string)$win);
        return match ($w) {
            'hamming' => SignalWindows::hamming((int)$M),
            'hann', 'hanning' => SignalWindows::hann((int)$M),
            'blackman' => SignalWindows::blackman((int)$M),
            'kaiser' => SignalWindows::kaiser((int)$M, (float)$beta),
            default => SignalWindows::hann((int)$M),
        };
    }

    public static function group_delay(...$args)
    {
        return null;
    }

    public static function hilbert(...$args)
    {
        return $args[0] ?? null;
    }

    public static function hilbert2(...$args)
    {
        return SignalStubs::hilbert2(...$args);
    }

    public static function iircomb(...$args)
    {
        return null;
    }

    public static function iirdesign(...$args)
    {
        return null;
    }

    public static function iirfilter(...$args)
    {
        return null;
    }

    public static function iirnotch(...$args)
    {
        return null;
    }

    public static function iirpeak(...$args)
    {
        return null;
    }

    public static function impulse(...$args)
    {
        return null;
    }

    public static function invres(...$args)
    {
        return null;
    }

    public static function invresz(...$args)
    {
        return null;
    }

    public static function istft(...$args)
    {
        return SignalSTFT::istft(...$args);
    }

    public static function kaiser_atten(...$args)
    {
        return null;
    }

    public static function kaiser_beta(...$args)
    {
        return null;
    }

    public static function kaiserord(...$args)
    {
        return null;
    }

    public static function lfilter(...$args)
    {
        $b = $args[0] ?? [];
        $a = $args[1] ?? [1.0];
        $x = $args[2] ?? [];
        if (!is_array($x)) return $x;
        $y = array_fill(0, count($x), 0.0);
        for ($n = 0; $n < count($x); $n++) {
            $acc = 0.0;
            for ($i = 0; $i < count($b); $i++) {
                if ($n - $i >= 0) $acc += $b[$i] * $x[$n - $i];
            }
            for ($j = 1; $j < count($a); $j++) {
                if ($n - $j >= 0) $acc -= $a[$j] * $y[$n - $j];
            }
            $y[$n] = $acc / ($a[0] ?? 1.0);
        }
        return $y;
    }

    public static function lfilter_zi(...$args)
    {
        return SignalStubs::lfilter_zi(...$args);
    }

    public static function lfiltic(...$args)
    {
        return null;
    }

    public static function lombscargle(...$args)
    {
        return null;
    }

    public static function lp2bp(...$args)
    {
        return null;
    }

    public static function lp2bp_zpk(...$args)
    {
        return null;
    }

    public static function lp2bs(...$args)
    {
        return null;
    }

    public static function lp2bs_zpk(...$args)
    {
        return null;
    }

    public static function lp2hp(...$args)
    {
        return null;
    }

    public static function lp2hp_zpk(...$args)
    {
        return null;
    }

    public static function lp2lp(...$args)
    {
        return null;
    }

    public static function lp2lp_zpk(...$args)
    {
        return null;
    }

    public static function lsim(...$args)
    {
        return null;
    }

    public static function max_len_seq(...$args)
    {
        return null;
    }

    public static function medfilt(...$args)
    {
        return SignalStubs::medfilt(...$args);
    }

    public static function medfilt2d(...$args)
    {
        $x = $args[0] ?? [];
        $size = $args[1] ?? 3;
        return Ndimage::median_filter($x, (int)$size);
    }

    public static function minimum_phase(...$args)
    {
        return $args[0] ?? null;
    }

    public static function normalize(...$args)
    {
        $x = $args[0] ?? [];
        if (!is_array($x)) return $x;
        $norm = 0.0;
        foreach ($x as $v) $norm += $v * $v;
        $norm = sqrt($norm);
        if ($norm == 0.0) return $x;
        return array_map(fn($v) => $v / $norm, $x);
    }

    public static function oaconvolve(...$args)
    {
        return SignalStubs::oaconvolve(...$args);
    }

    public static function order_filter(...$args)
    {
        $x = $args[0] ?? [];
        $rank = (int)($args[1] ?? 0);
        $size = (int)($args[2] ?? 3);
        $out = [];
        $r = intdiv($size, 2);
        for ($i = 0; $i < count($x); $i++) {
            $win = [];
            for ($j = $i - $r; $j <= $i + $r; $j++) {
                $jj = max(0, min(count($x) - 1, $j));
                $win[] = $x[$jj];
            }
            sort($win);
            $idx = max(0, min(count($win) - 1, $rank));
            $out[] = $win[$idx];
        }
        return $out;
    }

    public static function peak_prominences(...$args)
    {
        return SignalStubs::peak_prominences(...$args);
    }

    public static function peak_widths(...$args)
    {
        return SignalStubs::peak_widths(...$args);
    }

    public static function periodogram(...$args)
    {
        return SignalSpectral::periodogram(...$args);
    }

    public static function place_poles(...$args)
    {
        return null;
    }

    public static function qspline1d(...$args)
    {
        return null;
    }

    public static function qspline1d_eval(...$args)
    {
        return null;
    }

    public static function qspline2d(...$args)
    {
        return null;
    }

    public static function remez(...$args)
    {
        return null;
    }

    public static function resample(...$args)
    {
        return SignalResample::resample(...$args);
    }

    public static function resample_poly(...$args)
    {
        $x = $args[0] ?? [];
        $up = (int)($args[1] ?? 1);
        $down = (int)($args[2] ?? 1);
        if ($up <= 0 || $down <= 0) return $x;
        $upsampled = [];
        foreach ($x as $v) {
            $upsampled[] = $v;
            for ($i = 1; $i < $up; $i++) $upsampled[] = 0.0;
        }
        $out = [];
        for ($i = 0; $i < count($upsampled); $i += $down) $out[] = $upsampled[$i];
        return $out;
    }

    public static function residue(...$args)
    {
        return null;
    }

    public static function residuez(...$args)
    {
        return null;
    }

    public static function savgol_coeffs(...$args)
    {
        return SignalStubs::savgol_coeffs(...$args);
    }

    public static function savgol_filter(...$args)
    {
        return SignalStubs::savgol_filter(...$args);
    }

    public static function sawtooth(...$args)
    {
        $t = $args[0] ?? [];
        return array_map(fn($v) => 2.0 * ($v / (2 * M_PI) - floor(0.5 + $v / (2 * M_PI))), (array)$t);
    }

    public static function sepfir2d(...$args)
    {
        return null;
    }

    public static function sos2tf(...$args)
    {
        return null;
    }

    public static function sos2zpk(...$args)
    {
        return null;
    }

    public static function sosfilt(...$args)
    {
        return null;
    }

    public static function sosfilt_zi(...$args)
    {
        return null;
    }

    public static function sosfiltfilt(...$args)
    {
        return null;
    }

    public static function sosfreqz(...$args)
    {
        return null;
    }

    public static function spectrogram(...$args)
    {
        return SignalStubs::spectrogram(...$args);
    }

    public static function spline_filter(...$args)
    {
        return null;
    }

    public static function square(...$args)
    {
        $t = $args[0] ?? [];
        return array_map(fn($v) => (sin($v) >= 0.0 ? 1.0 : -1.0), (array)$t);
    }

    public static function ss2tf(...$args)
    {
        return null;
    }

    public static function ss2zpk(...$args)
    {
        return null;
    }

    public static function step(...$args)
    {
        return null;
    }

    public static function stft(...$args)
    {
        return SignalSTFT::stft(...$args);
    }

    public static function sweep_poly(...$args)
    {
        return null;
    }

    public static function symiirorder1(...$args)
    {
        return null;
    }

    public static function symiirorder2(...$args)
    {
        return null;
    }

    public static function tf2sos(...$args)
    {
        return null;
    }

    public static function tf2ss(...$args)
    {
        return null;
    }

    public static function tf2zpk(...$args)
    {
        return null;
    }

    public static function unique_roots(...$args)
    {
        return null;
    }

    public static function unit_impulse(...$args)
    {
        $n = (int)($args[0] ?? 1);
        $idx = (int)($args[1] ?? 0);
        $out = array_fill(0, $n, 0.0);
        if ($idx >= 0 && $idx < $n) $out[$idx] = 1.0;
        return $out;
    }

    public static function upfirdn(...$args)
    {
        return SignalStubs::upfirdn(...$args);
    }

    public static function vectorstrength(...$args)
    {
        $x = $args[0] ?? [];
        $period = (float)($args[1] ?? 1.0);
        $angles = array_map(fn($v) => 2.0 * M_PI * $v / $period, (array)$x);
        $sin_sum = array_sum(array_map('sin', $angles));
        $cos_sum = array_sum(array_map('cos', $angles));
        $n = count($angles);
        return $n > 0 ? sqrt($sin_sum * $sin_sum + $cos_sum * $cos_sum) / $n : 0.0;
    }

    public static function welch(...$args)
    {
        return SignalSpectral::welch(...$args);
    }

    public static function wiener(...$args)
    {
        return SignalStubs::wiener(...$args);
    }

    public static function zoom_fft(...$args)
    {
        return null;
    }

    public static function zpk2sos(...$args)
    {
        return null;
    }

    public static function zpk2ss(...$args)
    {
        return null;
    }

    public static function zpk2tf(...$args)
    {
        return null;
    }

    private static function conv2d(array $a, array $b, string $mode = 'full', bool $correlate = false): array
    {
        $ha = count($a); $wa = $ha ? count($a[0]) : 0;
        $hb = count($b); $wb = $hb ? count($b[0]) : 0;
        if ($ha == 0 || $wa == 0 || $hb == 0 || $wb == 0) return [];
        if (!$correlate) {
            $b = array_reverse(array_map('array_reverse', $b));
        }
        $out_h = $ha + $hb - 1;
        $out_w = $wa + $wb - 1;
        $out = array_fill(0, $out_h, array_fill(0, $out_w, 0.0));
        for ($i = 0; $i < $ha; $i++) {
            for ($j = 0; $j < $wa; $j++) {
                for ($m = 0; $m < $hb; $m++) {
                    for ($n = 0; $n < $wb; $n++) {
                        $out[$i + $m][$j + $n] += $a[$i][$j] * $b[$m][$n];
                    }
                }
            }
        }
        if ($mode === 'full') return $out;
        if ($mode === 'same') {
            $start_i = intdiv($out_h - $ha, 2);
            $start_j = intdiv($out_w - $wa, 2);
            $res = [];
            for ($i = 0; $i < $ha; $i++) {
                $row = [];
                for ($j = 0; $j < $wa; $j++) {
                    $row[] = $out[$start_i + $i][$start_j + $j];
                }
                $res[] = $row;
            }
            return $res;
        }
        // valid
        $res = [];
        for ($i = 0; $i <= $ha - $hb; $i++) {
            $row = [];
            for ($j = 0; $j <= $wa - $wb; $j++) {
                $row[] = $out[$i + $hb - 1][$j + $wb - 1];
            }
            $res[] = $row;
        }
        return $res;
    }
}
