# SciPHP API

## Top-Level Modules
- Signal
- Linalg
- Stats
- Optimize
- Integrate
- Interpolate
- Special
- Sparse
- Spatial
- NDImage
- IO
- Cluster
- Constants, Datasets, Differentiate, FFT, FFTPack

## Signal (Selected)
- fft, ifft, fftshift
- convolve, correlate
- resample, periodogram, welch
- stft, istft, find_peaks
- windows: hamming, hann, blackman, kaiser

## Linalg (Selected)
- qr, svd, lu
- solve, det, inv, norm, pinv
- matrix_rank, cond, eig

## Stats (Selected)
- norm, binom, poisson
- ttest_1samp, linregress
- mean, median, std, var, zscore, describe

## Optimize (Selected)
- minimize, curve_fit, root, least_squares

## Integrate
- quad, simps, trapezoid, odeint, solve_ivp

## Interpolate
- interp1d, spline, splrep, splev, griddata

## Special
- erf, gamma, gammaln, expit, logsumexp (plus many placeholders)

## Usage
```php
use SciPHP\SciPHP as sp;
use NumPHP\NumPHP as np;

$y = sp::interp1d([0,1,2],[0,1,4], 1.5);
$area = sp::quad(fn($x)=>$x*$x, 0, 1);
$spec = sp::fft(np::array([1,2,3,4]));
```
