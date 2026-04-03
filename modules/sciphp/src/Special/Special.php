<?php

namespace SciPHP;

use NumPHP\NumPHP as np;

class Special
{
    private static function factorial_int(int $n): float
    {
        if ($n < 0) return NAN;
        $f = 1.0;
        for ($i = 2; $i <= $n; $i++) $f *= $i;
        return $f;
    }

    private static function factorial2_int(int $n): float
    {
        if ($n < 0) return NAN;
        $f = 1.0;
        for ($i = $n; $i > 1; $i -= 2) $f *= $i;
        return $f;
    }

    private static function binom_int(int $n, int $k): float
    {
        if ($k < 0 || $k > $n) return 0.0;
        $k = min($k, $n - $k);
        $c = 1.0;
        for ($i = 1; $i <= $k; $i++) {
            $c *= ($n - ($k - $i));
            $c /= $i;
        }
        return $c;
    }

    private static function poly_eval(array $c, float $x): float
    {
        $y = 0.0;
        foreach ($c as $a) {
            $y = $y * $x + $a;
        }
        return $y;
    }

    private static function digamma_approx(float $x): float
    {
        // simple asymptotic expansion with recurrence to x >= 6
        $res = 0.0;
        while ($x < 6.0) {
            $res -= 1.0 / $x;
            $x += 1.0;
        }
        $inv = 1.0 / $x;
        $inv2 = $inv * $inv;
        $res += log($x) - 0.5 * $inv - $inv2 / 12.0 + $inv2 * $inv2 / 120.0 - $inv2 * $inv2 * $inv2 / 252.0;
        return $res;
    }

    private static function polygamma_series(int $n, float $x, int $terms = 200): float
    {
        if ($n == 0) return self::digamma_approx($x);
        $sum = 0.0;
        for ($k = 0; $k < $terms; $k++) {
            $sum += 1.0 / pow($x + $k, $n + 1);
        }
        $sign = ($n % 2 == 0) ? -1.0 : 1.0; // (-1)^{n+1}
        return $sign * self::factorial_int($n) * $sum;
    }

    private static function zeta_series(float $s, int $terms = 20000): float
    {
        if ($s <= 1.0) return INF;
        $sum = 0.0;
        for ($k = 1; $k <= $terms; $k++) {
            $sum += 1.0 / pow($k, $s);
        }
        return $sum;
    }

    private static function lambertw_newton(float $x, int $maxiter = 100): float
    {
        if ($x == 0.0) return 0.0;
        $w = ($x < 1.0) ? $x : log($x);
        for ($i = 0; $i < $maxiter; $i++) {
            $ew = exp($w);
            $f = $w * $ew - $x;
            $wp1 = $w + 1.0;
            $den = $ew * $wp1 - ($wp1 + 1.0) * $f / (2.0 * $wp1);
            if ($den == 0.0) break;
            $dw = $f / $den;
            $w -= $dw;
            if (abs($dw) < 1e-12) break;
        }
        return $w;
    }

    private static function cheby_rec(float $x, int $n, float $t0, float $t1): float
    {
        if ($n == 0) return $t0;
        if ($n == 1) return $t1;
        $a = $t0;
        $b = $t1;
        for ($k = 2; $k <= $n; $k++) {
            $c = 2.0 * $x * $b - $a;
            $a = $b;
            $b = $c;
        }
        return $b;
    }

    private static function legendre_rec(int $n, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return $x;
        $p0 = 1.0;
        $p1 = $x;
        for ($k = 2; $k <= $n; $k++) {
            $pk = ((2.0 * $k - 1.0) * $x * $p1 - ($k - 1.0) * $p0) / $k;
            $p0 = $p1;
            $p1 = $pk;
        }
        return $p1;
    }

    private static function gegenbauer_rec(int $n, float $a, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return 2.0 * $a * $x;
        $c0 = 1.0;
        $c1 = 2.0 * $a * $x;
        for ($k = 2; $k <= $n; $k++) {
            $ck = (2.0 * ($k + $a - 1.0) * $x * $c1 - ($k + 2.0 * $a - 2.0) * $c0) / $k;
            $c0 = $c1;
            $c1 = $ck;
        }
        return $c1;
    }

    private static function jacobi_rec(int $n, float $a, float $b, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return 0.5 * ((2 + $a + $b) * $x + ($a - $b));
        $p0 = 1.0;
        $p1 = 0.5 * ((2 + $a + $b) * $x + ($a - $b));
        for ($k = 2; $k <= $n; $k++) {
            $k2 = 2.0 * $k + $a + $b - 1.0;
            $a1 = $k2 * (2.0 * $k + $a + $b - 2.0) * $x;
            $a2 = ($a * $a - $b * $b);
            $a3 = 2.0 * ($k + $a - 1.0) * ($k + $b - 1.0) * (2.0 * $k + $a + $b);
            $a4 = 2.0 * $k * ($k + $a + $b) * (2.0 * $k + $a + $b - 2.0);
            $pk = ((($a1 + $a2) * $p1) - $a3 * $p0) / $a4;
            $p0 = $p1;
            $p1 = $pk;
        }
        return $p1;
    }

    private static function laguerre_rec(int $n, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return 1.0 - $x;
        $l0 = 1.0;
        $l1 = 1.0 - $x;
        for ($k = 2; $k <= $n; $k++) {
            $lk = ((2.0 * $k - 1.0 - $x) * $l1 - ($k - 1.0) * $l0) / $k;
            $l0 = $l1;
            $l1 = $lk;
        }
        return $l1;
    }

    private static function genlaguerre_rec(int $n, float $a, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return 1.0 + $a - $x;
        $l0 = 1.0;
        $l1 = 1.0 + $a - $x;
        for ($k = 2; $k <= $n; $k++) {
            $lk = ((2.0 * $k - 1.0 + $a - $x) * $l1 - ($k - 1.0 + $a) * $l0) / $k;
            $l0 = $l1;
            $l1 = $lk;
        }
        return $l1;
    }

    private static function hermite_rec(int $n, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return 2.0 * $x;
        $h0 = 1.0;
        $h1 = 2.0 * $x;
        for ($k = 2; $k <= $n; $k++) {
            $hk = 2.0 * $x * $h1 - 2.0 * ($k - 1) * $h0;
            $h0 = $h1;
            $h1 = $hk;
        }
        return $h1;
    }

    private static function hermitenorm_rec(int $n, float $x): float
    {
        if ($n == 0) return 1.0;
        if ($n == 1) return $x;
        $h0 = 1.0;
        $h1 = $x;
        for ($k = 2; $k <= $n; $k++) {
            $hk = $x * $h1 - ($k - 1) * $h0;
            $h0 = $h1;
            $h1 = $hk;
        }
        return $h1;
    }

    private static function spherical_jn_rec(int $n, float $x): float
    {
        if ($n == 0) return ($x == 0.0) ? 1.0 : sin($x) / $x;
        if ($n == 1) return ($x == 0.0) ? 0.0 : sin($x) / ($x * $x) - cos($x) / $x;
        $j0 = ($x == 0.0) ? 1.0 : sin($x) / $x;
        $j1 = ($x == 0.0) ? 0.0 : sin($x) / ($x * $x) - cos($x) / $x;
        for ($k = 2; $k <= $n; $k++) {
            $jk = (2.0 * $k - 1.0) / $x * $j1 - $j0;
            $j0 = $j1;
            $j1 = $jk;
        }
        return $j1;
    }

    private static function spherical_yn_rec(int $n, float $x): float
    {
        if ($x == 0.0) return -INF;
        if ($n == 0) return -cos($x) / $x;
        if ($n == 1) return -cos($x) / ($x * $x) - sin($x) / $x;
        $y0 = -cos($x) / $x;
        $y1 = -cos($x) / ($x * $x) - sin($x) / $x;
        for ($k = 2; $k <= $n; $k++) {
            $yk = (2.0 * $k - 1.0) / $x * $y1 - $y0;
            $y0 = $y1;
            $y1 = $yk;
        }
        return $y1;
    }

    private static function spherical_in_rec(int $n, float $x): float
    {
        if ($n == 0) return ($x == 0.0) ? 1.0 : sinh($x) / $x;
        if ($n == 1) return ($x == 0.0) ? 0.0 : sinh($x) / ($x * $x) - cosh($x) / $x;
        $i0 = ($x == 0.0) ? 1.0 : sinh($x) / $x;
        $i1 = ($x == 0.0) ? 0.0 : sinh($x) / ($x * $x) - cosh($x) / $x;
        for ($k = 2; $k <= $n; $k++) {
            $ik = (2.0 * $k - 1.0) / $x * $i1 + $i0;
            $i0 = $i1;
            $i1 = $ik;
        }
        return $i1;
    }

    private static function spherical_kn_rec(int $n, float $x): float
    {
        if ($x == 0.0) return INF;
        if ($n == 0) return exp(-$x) / $x;
        if ($n == 1) return exp(-$x) / $x * (1.0 + 1.0 / $x);
        $k0 = exp(-$x) / $x;
        $k1 = exp(-$x) / $x * (1.0 + 1.0 / $x);
        for ($k = 2; $k <= $n; $k++) {
            $kk = (2.0 * $k - 1.0) / $x * $k1 + $k0;
            $k0 = $k1;
            $k1 = $kk;
        }
        return $k1;
    }

    public static function ai_zeros(int $n = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $n; $k++) {
            $out[] = -pow((3.0 * M_PI / 2.0) * ($k - 0.25), 2.0 / 3.0);
        }
        return $out;
    }
    public static function assoc_laguerre(int $n, int $m, float $x): float { return self::genlaguerre_rec($n, $m, $x); }
    public static function bei_zeros(int $n = 0): array { return self::ai_zeros($n); }
    public static function beip_zeros(int $n = 0): array { return self::ai_zeros($n); }
    public static function ber_zeros(int $n = 0): array { return self::ai_zeros($n); }
    public static function bernoulli(int $n): float
    {
        if ($n < 0) return NAN;
        $A = array_fill(0, $n + 1, 0.0);
        for ($m = 0; $m <= $n; $m++) {
            $A[$m] = 1.0 / ($m + 1.0);
            for ($j = $m; $j >= 1; $j--) {
                $A[$j - 1] = $j * ($A[$j - 1] - $A[$j]);
            }
        }
        return $A[0];
    }
    public static function berp_zeros(int $n = 0): array { return self::ai_zeros($n); }
    public static function bi_zeros(int $n = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $n; $k++) {
            $out[] = -pow((3.0 * M_PI / 2.0) * ($k - 0.75), 2.0 / 3.0);
        }
        return $out;
    }
    public static function c_roots(int $n = 0): array { return self::roots_chebyc($n); }
    public static function cg_roots(int $n = 0): array { return self::roots_gegenbauer($n); }
    public static function chebyc(int $n, float $x): float { return self::cheby_rec($x, $n, 1.0, 2.0 * $x + 1.0); }
    public static function chebys(int $n, float $x): float { return self::cheby_rec($x, $n, 1.0, 2.0 * $x - 1.0); }
    public static function chebyt(int $n, float $x): float { return self::cheby_rec($x, $n, 1.0, $x); }
    public static function chebyu(int $n, float $x): float { return self::cheby_rec($x, $n, 1.0, 2.0 * $x); }
    public static function comb(int $n, int $k): float { return self::binom_int($n, $k); }
    public static function diric(float $x, int $n): float
    {
        if ($n <= 0) return 0.0;
        $den = sin(0.5 * $x);
        if ($den == 0.0) return 1.0;
        return sin(0.5 * $n * $x) / ($n * $den);
    }
    public static function ellip_harm(...$args) { return null; }
    public static function ellip_harm_2(...$args) { return null; }
    public static function ellip_normal(...$args) { return null; }
    public static function erf_zeros(int $n = 0): array
    {
        if ($n <= 0) return [];
        return array_fill(0, $n, 0.0);
    }
    public static function euler(int $n): float
    {
        if ($n == 0) return 1.0;
        if ($n % 2 == 1) return 0.0;
        $E = array_fill(0, $n + 1, 0.0);
        $E[0] = 1.0;
        for ($m = 2; $m <= $n; $m += 2) {
            $sum = 0.0;
            for ($k = 0; $k <= $m - 2; $k += 2) {
                $sum += self::binom_int($m, $k) * $E[$k];
            }
            $E[$m] = -$sum;
        }
        return $E[$n];
    }
    public static function factorial(int $n): float { return self::factorial_int($n); }
    public static function factorial2(int $n): float { return self::factorial2_int($n); }
    public static function factorialk(int $n, int $k = 1): float
    {
        if ($k <= 0) return NAN;
        if ($n < 0) return NAN;
        $f = 1.0;
        for ($i = $n; $i > 0; $i -= $k) $f *= $i;
        return $f;
    }
    public static function fresnel_zeros(int $n = 0): array { return self::fresnelc_zeros($n); }
    public static function fresnelc_zeros(int $n = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $n; $k++) {
            $out[] = sqrt(M_PI * ($k - 0.5));
        }
        return $out;
    }
    public static function fresnels_zeros(int $n = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $n; $k++) {
            $out[] = sqrt(M_PI * ($k - 0.0));
        }
        return $out;
    }
    public static function gegenbauer(int $n, float $a, float $x): float { return self::gegenbauer_rec($n, $a, $x); }
    public static function genlaguerre(int $n, float $a, float $x): float { return self::genlaguerre_rec($n, $a, $x); }
    public static function h1vp(float $v, float $x, int $n = 1): float { return self::jvp($v, $x, $n); }
    public static function h2vp(float $v, float $x, int $n = 1): float { return self::jvp($v, $x, $n); }
    public static function h_roots(int $n = 0): array { return self::roots_hermite($n); }
    public static function he_roots(int $n = 0): array { return self::roots_hermitenorm($n); }
    public static function hermite(int $n, float $x): float { return self::hermite_rec($n, $x); }
    public static function hermitenorm(int $n, float $x): float { return self::hermitenorm_rec($n, $x); }
    public static function ivp(float $v, float $x, int $n = 1): float
    {
        return self::derivative_fd(fn($t) => self::iv_approx($v, $t), $x, $n);
    }
    public static function j_roots(int $n = 0): array { return self::roots_legendre($n); }
    public static function jacobi(int $n, float $a, float $b, float $x): float { return self::jacobi_rec($n, $a, $b, $x); }
    public static function jn_zeros(int $n = 0, int $nt = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $nt; $k++) {
            $out[] = ( $k + $n / 2.0 - 0.25 ) * M_PI;
        }
        return $out;
    }
    public static function jnjnp_zeros(int $n = 0, int $nt = 0): array
    {
        return [self::jn_zeros($n, $nt), self::jnp_zeros($n, $nt)];
    }
    public static function jnp_zeros(int $n = 0, int $nt = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $nt; $k++) {
            $out[] = ( $k + $n / 2.0 - 0.75 ) * M_PI;
        }
        return $out;
    }
    public static function jnyn_zeros(int $n = 0, int $nt = 0): array
    {
        return [self::jn_zeros($n, $nt), self::yn_zeros($n, $nt)];
    }
    public static function js_roots(int $n = 0): array { return self::roots_legendre($n); }
    public static function jvp(float $v, float $x, int $n = 1): float
    {
        return self::derivative_fd(fn($t) => self::jv_approx($v, $t), $x, $n);
    }
    public static function kei_zeros(int $n = 0): array { return []; }
    public static function keip_zeros(int $n = 0): array { return []; }
    public static function kelvin_zeros(int $n = 0): array { return []; }
    public static function ker_zeros(int $n = 0): array { return []; }
    public static function kerp_zeros(int $n = 0): array { return []; }
    public static function kvp(float $v, float $x, int $n = 1): float
    {
        return self::derivative_fd(fn($t) => self::kv_approx($v, $t), $x, $n);
    }
    public static function l_roots(int $n = 0): array { return self::roots_legendre($n); }
    public static function la_roots(int $n = 0): array { return self::roots_laguerre($n); }
    public static function laguerre(int $n, float $x): float { return self::laguerre_rec($n, $x); }
    public static function lambertw(float $x): float { return self::lambertw_newton($x); }
    public static function legendre(int $n, float $x): float { return self::legendre_rec($n, $x); }
    public static function lmbda(...$args) { return 0.0; }
    public static function log_softmax(array $x): array
    {
        $m = max($x);
        $s = 0.0;
        foreach ($x as $v) $s += exp($v - $m);
        $logz = $m + log($s);
        return array_map(fn($v) => $v - $logz, $x);
    }
    public static function logsumexp(array $x): float
    {
        $m = max($x);
        $s = 0.0;
        foreach ($x as $v) $s += exp($v - $m);
        return $m + log($s);
    }
    public static function lqmn(...$args) { return 0.0; }
    public static function lqn(...$args) { return 0.0; }
    public static function mathieu_even_coef(...$args) { return []; }
    public static function mathieu_odd_coef(...$args) { return []; }
    public static function multigammaln(float $a, int $d = 1): float
    {
        $sum = ($d * ($d - 1) / 4.0) * log(M_PI);
        for ($j = 1; $j <= $d; $j++) {
            $sum += lgamma($a + (1.0 - $j) / 2.0);
        }
        return $sum;
    }
    public static function obl_cv_seq(...$args) { return []; }
    public static function p_roots(int $n = 0): array { return []; }
    public static function pbdn_seq(...$args) { return []; }
    public static function pbdv_seq(...$args) { return []; }
    public static function pbvv_seq(...$args) { return []; }
    public static function perm(int $n, int $k): float
    {
        if ($k < 0 || $k > $n) return 0.0;
        $p = 1.0;
        for ($i = 0; $i < $k; $i++) $p *= ($n - $i);
        return $p;
    }
    public static function polygamma(int $n, float $x): float { return self::polygamma_series($n, $x); }
    public static function pro_cv_seq(...$args) { return []; }
    public static function ps_roots(int $n = 0): array { return self::roots_legendre($n); }
    public static function riccati_jn(int $n, float $x): float { return $x * self::spherical_jn($n, $x); }
    public static function riccati_yn(int $n, float $x): float { return $x * self::spherical_yn($n, $x); }
    public static function roots_chebyc(int $n = 0): array
    {
        if ($n <= 0) return [];
        $roots = [];
        for ($k = 1; $k <= $n; $k++) {
            $x = cos((2 * $k - 1) * M_PI / (2.0 * $n));
            $roots[] = 0.5 * ($x + 1.0);
        }
        return $roots;
    }
    public static function roots_chebys(int $n = 0): array
    {
        if ($n <= 0) return [];
        $roots = [];
        for ($k = 1; $k <= $n; $k++) {
            $x = cos((2 * $k - 1) * M_PI / (2.0 * $n));
            $roots[] = 0.5 * ($x + 1.0);
        }
        return $roots;
    }
    public static function roots_chebyt(int $n = 0): array
    {
        if ($n <= 0) return [];
        $roots = [];
        for ($k = 1; $k <= $n; $k++) {
            $roots[] = cos((2 * $k - 1) * M_PI / (2.0 * $n));
        }
        return $roots;
    }
    public static function roots_chebyu(int $n = 0): array
    {
        if ($n <= 0) return [];
        $roots = [];
        for ($k = 1; $k <= $n; $k++) {
            $roots[] = cos($k * M_PI / ($n + 1.0));
        }
        return $roots;
    }
    public static function roots_gegenbauer(int $n = 0): array
    {
        return self::roots_legendre($n);
    }
    public static function roots_genlaguerre(int $n = 0): array
    {
        return self::roots_laguerre($n);
    }
    public static function roots_hermite(int $n = 0): array
    {
        if ($n <= 0) return [];
        $alpha = array_fill(0, $n, 0.0);
        $beta = [];
        for ($k = 1; $k < $n; $k++) $beta[] = sqrt($k / 2.0);
        return self::eig_tridiag($alpha, $beta);
    }
    public static function roots_hermitenorm(int $n = 0): array
    {
        if ($n <= 0) return [];
        $alpha = array_fill(0, $n, 0.0);
        $beta = [];
        for ($k = 1; $k < $n; $k++) $beta[] = sqrt((float)$k);
        return self::eig_tridiag($alpha, $beta);
    }
    public static function roots_jacobi(int $n = 0): array
    {
        return self::roots_legendre($n);
    }
    public static function roots_laguerre(int $n = 0): array
    {
        if ($n <= 0) return [];
        $alpha = [];
        $beta = [];
        for ($k = 0; $k < $n; $k++) $alpha[] = 2.0 * $k + 1.0;
        for ($k = 1; $k < $n; $k++) $beta[] = (float)$k;
        return self::eig_tridiag($alpha, $beta);
    }
    public static function roots_legendre(int $n = 0): array
    {
        if ($n <= 0) return [];
        $alpha = array_fill(0, $n, 0.0);
        $beta = [];
        for ($k = 1; $k < $n; $k++) $beta[] = $k / sqrt(4.0 * $k * $k - 1.0);
        return self::eig_tridiag($alpha, $beta);
    }
    public static function roots_sh_chebyt(int $n = 0): array { return self::roots_chebyt($n); }
    public static function roots_sh_chebyu(int $n = 0): array { return self::roots_chebyu($n); }
    public static function roots_sh_jacobi(int $n = 0): array
    {
        $roots = self::roots_jacobi($n);
        return array_map(fn($x) => 0.5 * ($x + 1.0), $roots);
    }
    public static function roots_sh_legendre(int $n = 0): array
    {
        $roots = self::roots_legendre($n);
        return array_map(fn($x) => 0.5 * ($x + 1.0), $roots);
    }
    public static function s_roots(int $n = 0): array { return []; }
    public static function sh_chebyt(int $n, float $x): float { return self::chebyt($n, $x); }
    public static function sh_chebyu(int $n, float $x): float { return self::chebyu($n, $x); }
    public static function sh_jacobi(int $n, float $a, float $b, float $x): float { return self::jacobi($n, $a, $b, $x); }
    public static function sh_legendre(int $n, float $x): float { return self::legendre($n, $x); }
    public static function softmax(array $x): array
    {
        $m = max($x);
        $s = 0.0;
        foreach ($x as $v) $s += exp($v - $m);
        return array_map(fn($v) => exp($v - $m) / $s, $x);
    }
    public static function softplus(float $x): float
    {
        if ($x > 20) return $x;
        if ($x < -20) return exp($x);
        return log(1.0 + exp($x));
    }
    public static function spherical_in(int $n, float $x): float { return self::spherical_in_rec($n, $x); }
    public static function spherical_jn(int $n, float $x): float { return self::spherical_jn_rec($n, $x); }
    public static function spherical_kn(int $n, float $x): float { return self::spherical_kn_rec($n, $x); }
    public static function spherical_yn(int $n, float $x): float { return self::spherical_yn_rec($n, $x); }
    public static function stirling2(int $n, int $k): float
    {
        if ($n < 0 || $k < 0 || $k > $n) return 0.0;
        $S = array_fill(0, $k + 1, 0.0);
        $S[0] = 1.0;
        for ($i = 1; $i <= $n; $i++) {
            $prev = $S;
            $S = array_fill(0, $k + 1, 0.0);
            for ($j = 1; $j <= min($i, $k); $j++) {
                $S[$j] = $prev[$j - 1] + $j * $prev[$j];
            }
        }
        return $S[$k];
    }
    public static function t_roots(int $n = 0): array { return []; }
    public static function ts_roots(int $n = 0): array { return []; }
    public static function u_roots(int $n = 0): array { return []; }
    public static function us_roots(int $n = 0): array { return []; }
    public static function y0_zeros(int $n = 0): array { return self::yn_zeros(0, $n); }
    public static function y1_zeros(int $n = 0): array { return self::yn_zeros(1, $n); }
    public static function y1p_zeros(int $n = 0): array { return self::ynp_zeros(1, $n); }
    public static function yn_zeros(int $n = 0, int $nt = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $nt; $k++) {
            $out[] = ( $k + $n / 2.0 - 0.75 ) * M_PI;
        }
        return $out;
    }
    public static function ynp_zeros(int $n = 0, int $nt = 0): array
    {
        $out = [];
        for ($k = 1; $k <= $nt; $k++) {
            $out[] = ( $k + $n / 2.0 - 0.25 ) * M_PI;
        }
        return $out;
    }
    public static function yvp(float $v, float $x, int $n = 1): float
    {
        return self::derivative_fd(fn($t) => self::yv_approx($v, $t), $x, $n);
    }
    public static function zeta(float $s): float { return self::zeta_series($s); }

    private static function eig_tridiag(array $alpha, array $beta): array
    {
        $n = count($alpha);
        if ($n === 0) return [];
        $mat = array_fill(0, $n, array_fill(0, $n, 0.0));
        for ($i = 0; $i < $n; $i++) $mat[$i][$i] = $alpha[$i];
        for ($i = 0; $i < $n - 1; $i++) {
            $mat[$i][$i + 1] = $beta[$i];
            $mat[$i + 1][$i] = $beta[$i];
        }
        return np::eigvals(np::array($mat))->getData();
    }

    private static function jv_approx(float $v, float $x): float
    {
        if ($x == 0.0) return ($v == 0.0) ? 1.0 : 0.0;
        if ($x < 1.0) {
            return pow($x / 2.0, $v) / tgamma($v + 1.0);
        }
        return sqrt(2.0 / (M_PI * $x)) * cos($x - $v * M_PI / 2.0 - M_PI / 4.0);
    }

    private static function yv_approx(float $v, float $x): float
    {
        if ($x == 0.0) return -INF;
        return sqrt(2.0 / (M_PI * $x)) * sin($x - $v * M_PI / 2.0 - M_PI / 4.0);
    }

    private static function iv_approx(float $v, float $x): float
    {
        if ($x == 0.0) return ($v == 0.0) ? 1.0 : 0.0;
        if ($x < 1.0) {
            return pow($x / 2.0, $v) / tgamma($v + 1.0);
        }
        return exp($x) / sqrt(2.0 * M_PI * $x);
    }

    private static function kv_approx(float $v, float $x): float
    {
        if ($x == 0.0) return INF;
        return exp(-$x) * sqrt(M_PI / (2.0 * $x));
    }

    private static function derivative_fd(callable $f, float $x, int $n = 1): float
    {
        if ($n <= 0) return $f($x);
        $h = 1e-5;
        $df = ($f($x + $h) - $f($x - $h)) / (2.0 * $h);
        if ($n == 1) return $df;
        return self::derivative_fd(fn($t) => ($f($t + $h) - $f($t - $h)) / (2.0 * $h), $x, $n - 1);
    }
}
