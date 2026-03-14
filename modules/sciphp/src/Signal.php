<?php

namespace SciPHP;

use SciPHP\Signal\FFT as SignalFFT;
use SciPHP\Signal\Convolve as SignalConvolve;
use SciPHP\Signal\Filter as SignalFilter;
use SciPHP\Signal\Windows as SignalWindows;
use SciPHP\Signal\Resample as SignalResample;
use SciPHP\Signal\Spectral as SignalSpectral;
use SciPHP\Signal\STFT as SignalSTFT;
use SciPHP\Signal\Peaks as SignalPeaks;

class Signal
{
    public static function fft($a) { return SignalFFT::fft($a); }
    public static function ifft($a) { return SignalFFT::ifft($a); }
    public static function fftshift($a) { return SignalFFT::fftshift($a); }
    public static function convolve($a, $b) { return SignalConvolve::convolve($a, $b); }
    public static function correlate($a, $b) { return SignalConvolve::correlate($a, $b); }
    public static function moving_average($x, int $window = 3) { return SignalFilter::moving_average($x, $window); }
    public static function lowpass($x, float $alpha = 0.2) { return SignalFilter::lowpass($x, $alpha); }
    public static function filtfilt($x, float $alpha = 0.2) { return SignalFilter::filtfilt($x, $alpha); }
    public static function hamming(int $M) { return SignalWindows::hamming($M); }
    public static function hann(int $M) { return SignalWindows::hann($M); }
    public static function blackman(int $M) { return SignalWindows::blackman($M); }
    public static function kaiser(int $M, float $beta = 14.0) { return SignalWindows::kaiser($M, $beta); }
    public static function resample($x, int $num) { return SignalResample::resample($x, $num); }
    public static function periodogram($x) { return SignalSpectral::periodogram($x); }
    public static function welch($x, int $nperseg = 8) { return SignalSpectral::welch($x, $nperseg); }
    public static function stft($x, int $nperseg = 8, int $noverlap = 4) { return SignalSTFT::stft($x, $nperseg, $noverlap); }
    public static function istft(array $Zxx, int $nperseg = 8, int $noverlap = 4) { return SignalSTFT::istft($Zxx, $nperseg, $noverlap); }
    public static function find_peaks(array $x, float $height = null) { return SignalPeaks::find_peaks($x, $height); }

    // placeholders for filter design / transforms
    public static function butter(...$args) { return null; }
    public static function cheby1(...$args) { return null; }
    public static function cheby2(...$args) { return null; }
    public static function ellip(...$args) { return null; }
    public static function lfilter(...$args) { return null; }
    public static function decimate(...$args) { return null; }
    public static function resample_poly(...$args) { return null; }
    public static function chirp(...$args) { return null; }
    public static function hilbert(...$args) { return null; }
    public static function sawtooth(...$args) { return null; }
    public static function square(...$args) { return null; }
    public static function gausspulse(...$args) { return null; }
}
