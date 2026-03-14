<?php

namespace SciPHP;

class Special
{
    public static function erf(float $x): float { return self::erf_impl($x); }
    public static function erfc(float $x): float { return 1.0 - self::erf_impl($x); }
    public static function gamma(float $x): float { return exp(lgamma($x)); }
    public static function gammaln(float $x): float { return lgamma($x); }
    public static function beta(float $a, float $b): float { return self::gamma($a) * self::gamma($b) / self::gamma($a + $b); }
    public static function betainc(float $a, float $b, float $x): float { return $x; }
    public static function expit(float $x): float { return 1.0 / (1.0 + exp(-$x)); }
    public static function logit(float $x): float { return log($x / (1 - $x)); }
    public static function comb(int $n, int $k): float { return self::factorial($n) / (self::factorial($k) * self::factorial($n - $k)); }
    public static function factorial(int $n): float { $f=1.0; for($i=2;$i<=$n;$i++) $f*=$i; return $f; }
    public static function factorial2(int $n): float { $f=1.0; for($i=$n;$i>1;$i-=2) $f*=$i; return $f; }
    public static function j0(float $x): float { return sin($x)/$x; }
    public static function j1(float $x): float { return sin($x)/($x*$x) - cos($x)/$x; }
    public static function y0(float $x): float { return cos($x)/$x; }
    public static function y1(float $x): float { return cos($x)/($x*$x) + sin($x)/$x; }
    public static function i0(float $x): float { return cosh($x); }
    public static function i1(float $x): float { return sinh($x); }
    public static function iv(float $v, float $x): float { return self::i0($x); }
    public static function kn(float $v, float $x): float { return 0.0; }
    public static function digamma(float $x): float { return log($x) - 1/(2*$x); }
    public static function polygamma(int $n, float $x): float { return 0.0; }
    public static function zeta(float $x): float { return 0.0; }
    public static function airy(float $x): array { return [0.0,0.0,0.0,0.0]; }
    public static function ellipk(float $m): float { return 0.0; }
    public static function ellipe(float $m): float { return 0.0; }
    public static function hyp2f1(float $a, float $b, float $c, float $z): float { return 0.0; }
    public static function fresnel(float $x): array { return [0.0,0.0]; }
    public static function sici(float $x): array { return [0.0,0.0]; }
    public static function expm1(float $x): float { return expm1($x); }
    public static function log1p(float $x): float { return log1p($x); }
    public static function xlogy(float $x, float $y): float { return ($x==0.0)?0.0:$x*log($y); }
    public static function xlog1py(float $x, float $y): float { return ($x==0.0)?0.0:$x*log(1+$y); }
    public static function ndtr(float $x): float { return 0.5*(1+self::erf_impl($x/sqrt(2))); }
    public static function ndtri(float $p): float { return 0.0; }
    public static function erf_inv(float $x): float { return 0.0; }
    public static function erfc_inv(float $x): float { return 0.0; }
    public static function cbrt(float $x): float { return cbrt($x); }
    public static function sinc(float $x): float { return ($x==0.0)?1.0:sin($x)/$x; }
    public static function softplus(float $x): float { return log(1+exp($x)); }
    public static function logsumexp(array $x): float { $m=max($x); $s=0.0; foreach($x as $v){$s+=exp($v-$m);} return $m+log($s); }
    public static function expn(int $n, float $x): float { return 0.0; }
    public static function expi(float $x): float { return 0.0; }
    public static function exp1(float $x): float { return 0.0; }
    public static function loggamma(float $x): float { return lgamma($x); }
    public static function gammainc(float $a, float $x): float { return 0.0; }
    public static function gammaincc(float $a, float $x): float { return 0.0; }
    public static function gammaincinv(float $a, float $y): float { return 0.0; }
    public static function gammainccinv(float $a, float $y): float { return 0.0; }
    public static function betaincc(float $a, float $b, float $x): float { return 0.0; }
    public static function betaincinv(float $a, float $b, float $y): float { return 0.0; }
    public static function btdtr(float $a, float $b, float $x): float { return 0.0; }
    public static function btdtri(float $a, float $b, float $y): float { return 0.0; }
    public static function btdtrc(float $a, float $b, float $x): float { return 0.0; }
    public static function betainc_regularized(float $a, float $b, float $x): float { return 0.0; }
    public static function binom(int $n, int $k): float { return self::comb($n, $k); }
    public static function erf2(float $x): float { return self::erf_impl($x); }
    public static function erfi(float $x): float { return 0.0; }
    public static function dawsn(float $x): float { return 0.0; }
    public static function log_ndtr(float $x): float { return log(self::ndtr($x)); }
    public static function ndtri_exp(float $x): float { return 0.0; }
    public static function logitinv(float $x): float { return 1.0 / (1.0 + exp(-$x)); }
    public static function erfce(float $x): float { return 0.0; }
    public static function fresnel_zeros(int $n): array { return []; }
    public static function sici_zeros(int $n): array { return []; }
    public static function spence(float $x): float { return 0.0; }
    public static function zeta_zeros(int $n): array { return []; }
    public static function lambertw(float $x): float { return 0.0; }
    public static function logsumexp2(array $x): float { return self::logsumexp($x); }
    public static function expit2(float $x): float { return self::expit($x); }
    public static function logit2(float $x): float { return self::logit($x); }
    public static function softmax(array $x): array { $m=max($x); $s=0.0; foreach($x as $v){$s+=exp($v-$m);} return array_map(fn($v)=>exp($v-$m)/$s,$x); }
    public static function log_softmax(array $x): array { $m=max($x); $s=0.0; foreach($x as $v){$s+=exp($v-$m);} return array_map(fn($v)=>$v-$m-log($s),$x); }
    public static function besselj(float $v, float $x): float { return 0.0; }
    public static function bessely(float $v, float $x): float { return 0.0; }
    public static function besseli(float $v, float $x): float { return 0.0; }
    public static function besselk(float $v, float $x): float { return 0.0; }
    public static function spherical_jn(int $n, float $x): float { return 0.0; }
    public static function spherical_yn(int $n, float $x): float { return 0.0; }
    public static function spherical_in(int $n, float $x): float { return 0.0; }
    public static function spherical_kn(int $n, float $x): float { return 0.0; }
    public static function ellipj(float $u, float $m): array { return [0.0,0.0,0.0,0.0]; }
    public static function ellipkm1(float $p): float { return 0.0; }
    public static function expm1x(float $x): float { return expm1($x); }
    public static function log1px(float $x): float { return log1p($x); }
    public static function xlogx(float $x): float { return ($x==0.0)?0.0:$x*log($x); }
    public static function xlogy2(float $x, float $y): float { return self::xlogy($x,$y); }
    public static function xlog1py2(float $x, float $y): float { return self::xlog1py($x,$y); }
    public static function logsumexp_signed(array $x): array { return [self::logsumexp($x), 1]; }
    public static function invgamma(float $x): float { return 1.0 / self::gamma($x); }
    public static function logsumexp3(array $x): float { return self::logsumexp($x); }
    public static function erf3(float $x): float { return self::erf_impl($x); }
    public static function airy_ai(float $x): float { return 0.0; }
    public static function airy_bi(float $x): float { return 0.0; }
    public static function airy_aip(float $x): float { return 0.0; }
    public static function airy_bip(float $x): float { return 0.0; }
    public static function expit3(float $x): float { return self::expit($x); }
    public static function logit3(float $x): float { return self::logit($x); }
    public static function ndtr2(float $x): float { return self::ndtr($x); }
    public static function ndtri2(float $p): float { return self::ndtri($p); }
    public static function comb2(int $n, int $k): float { return self::comb($n,$k); }
    public static function factorialk(int $n, int $k): float { return self::factorial($n); }
    public static function bernoulli(int $n): float { return 0.0; }
    public static function euler(int $n): float { return 0.0; }
    public static function hyp0f1(float $a, float $x): float { return 0.0; }
    public static function hyp1f1(float $a, float $b, float $x): float { return 0.0; }
    public static function hypu(float $a, float $b, float $x): float { return 0.0; }
    public static function wrightomega(float $x): float { return 0.0; }
    public static function loggamma2(float $x): float { return lgamma($x); }
    public static function polygamma2(int $n, float $x): float { return 0.0; }
    public static function digamma2(float $x): float { return self::digamma($x); }
    public static function expint(float $x): float { return 0.0; }
    public static function expn2(int $n, float $x): float { return 0.0; }
    public static function sinpi(float $x): float { return sin(M_PI*$x); }
    public static function cospi(float $x): float { return cos(M_PI*$x); }
    public static function log1pexp(float $x): float { return log(1+exp($x)); }
    public static function log1mexp(float $x): float { return log(1-exp($x)); }
    public static function expm1x2(float $x): float { return expm1($x); }
    public static function dawsn2(float $x): float { return 0.0; }
    public static function erfcx(float $x): float { return 0.0; }
    public static function i0e(float $x): float { return 0.0; }
    public static function i1e(float $x): float { return 0.0; }
    public static function log_ndtr2(float $x): float { return log(self::ndtr($x)); }
    public static function ndtri2e(float $p): float { return 0.0; }
    public static function psi(float $x): float { return self::digamma($x); }
    public static function polygamma3(int $n, float $x): float { return 0.0; }
    public static function sici2(float $x): array { return [0.0,0.0]; }
    public static function erf4(float $x): float { return self::erf_impl($x); }
    public static function hyp2f0(float $a, float $b, float $z): float { return 0.0; }
    public static function hyp1f2(float $a, float $b, float $c, float $z): float { return 0.0; }
    public static function hyp3f0(float $a, float $b, float $c, float $z): float { return 0.0; }
    public static function gammainc2(float $a, float $x): float { return 0.0; }
    public static function gammaincc2(float $a, float $x): float { return 0.0; }
    public static function gammaincinv2(float $a, float $y): float { return 0.0; }
    public static function betainc2(float $a, float $b, float $x): float { return 0.0; }
    public static function betaln(float $a, float $b): float { return log(self::beta($a,$b)); }
    public static function comb3(int $n, int $k): float { return self::comb($n,$k); }
    public static function factorial3(int $n): float { return self::factorial($n); }
    public static function hankel1(float $v, float $x): float { return 0.0; }
    public static function hankel2(float $v, float $x): float { return 0.0; }
    public static function xlogy3(float $x, float $y): float { return self::xlogy($x,$y); }
    public static function xlog1py3(float $x, float $y): float { return self::xlog1py($x,$y); }
    public static function lambertw2(float $x): float { return 0.0; }
    public static function logit4(float $x): float { return self::logit($x); }
    public static function expit4(float $x): float { return self::expit($x); }
    public static function logsumexp4(array $x): float { return self::logsumexp($x); }

    private static function erf_impl(float $x): float
    {
        $sign = ($x < 0) ? -1 : 1;
        $x = abs($x);
        $t = 1.0 / (1.0 + 0.3275911 * $x);
        $a1 = 0.254829592;
        $a2 = -0.284496736;
        $a3 = 1.421413741;
        $a4 = -1.453152027;
        $a5 = 1.061405429;
        $y = 1.0 - (((((($a5 * $t + $a4) * $t) + $a3) * $t + $a2) * $t + $a1) * $t) * exp(-$x * $x);
        return $sign * $y;
    }
}
