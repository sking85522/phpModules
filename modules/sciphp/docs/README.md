# SciPHP Docs

## Status
- Total implemented functions (public static): **1186**
- Phase 1: Signal (done)
- Phase 2: Linalg (done)
- Phase 3: Stats (done)
- Phase 4: Optimize (done)
- Phase 5: Integrate + Interpolate + Special (done)
- Phase 6: Signal deeper (STFT/ISTFT/Peaks + large stubs) (done)
- Phase 7: Sparse/Spatial/NDImage + IO/Datasets/Cluster scaffolding (done)
- Phase 8: SciPy list expansion across modules (done)

## Usage
```php
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../../numphp/autoload.php';
require_once __DIR__ . '/../../numphp/NumPHP.php';

use SciPHP\SciPHP as sp;
use NumPHP\NumPHP as np;

$fft = sp::fft(np::array([1,2,3,4]));
$qr  = sp::qr(np::array([[1,2],[3,4]]));
$val = sp::quad(fn($x)=>$x*$x, 0, 1);
$yi  = sp::interp1d([0,1,2],[0,1,4],1.5);
$peaks = sp::find_peaks([0,1,0,2,0]);
```

## Notes
- Pure PHP SciPy-style layer on NumPHP.
- Focus is functional coverage, not performance parity.
