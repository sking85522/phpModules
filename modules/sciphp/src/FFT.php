<?php

namespace SciPHP;

use SciPHP\Signal\FFT as SignalFFT;

class FFT
{
    public static function fft($a) { return SignalFFT::fft($a); }
    public static function ifft($a) { return SignalFFT::ifft($a); }
    public static function fftshift($a) { return SignalFFT::fftshift($a); }
}
