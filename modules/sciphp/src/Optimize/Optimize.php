<?php

namespace SciPHP;

class Optimize
{
    public static function bisect(callable $f, float $a, float $b): float { return 0.0; }

    public static function brentq(callable $f, float $a, float $b): float { return 0.0; }

    public static function brenth(callable $f, float $a, float $b): float { return 0.0; }

    public static function ridder(callable $f, float $a, float $b): float { return 0.0; }

    public static function toms748(callable $f, float $a, float $b): float { return 0.0; }

    public static function fixed_point(callable $f, $x0): float { return 0.0; }

    public static function basinhopping(callable $f, $x0): array { return []; }

    public static function differential_evolution(callable $f, array $bounds): array { return []; }

    public static function dual_annealing(callable $f, array $bounds): array { return []; }

    public static function shgo(callable $f, array $bounds): array { return []; }

    public static function direct(callable $f, array $bounds): array { return []; }

    public static function brute(callable $f, array $ranges): array { return []; }

    public static function fsolve(callable $f, $x0): array { return []; }

    public static function broyden1(callable $f, $x0): array { return []; }

    public static function broyden2(callable $f, $x0): array { return []; }

    public static function anderson(callable $f, $x0): array { return []; }

    public static function linearmixing(callable $f, $x0): array { return []; }

    public static function excitingmixing(callable $f, $x0): array { return []; }

    public static function diagbroyden(callable $f, $x0): array { return []; }

    public static function newton_krylov(callable $f, $x0): array { return []; }

    public static function fmin(callable $f, $x0): array { return []; }

    public static function fmin_powell(callable $f, $x0): array { return []; }

    public static function fmin_cg(callable $f, $x0): array { return []; }

    public static function fmin_bfgs(callable $f, $x0): array { return []; }

    public static function fmin_ncg(callable $f, $x0): array { return []; }

    public static function fmin_l_bfgs_b(callable $f, $x0): array { return []; }

    public static function fmin_tnc(callable $f, $x0): array { return []; }

    public static function fmin_cobyla(callable $f, $x0): array { return []; }

    public static function fmin_slsqp(callable $f, $x0): array { return []; }

    public static function linprog(array $c, array $A_ub = null, array $b_ub = null): array { return []; }

    public static function milp(array $c, array $constraints): array { return []; }

    public static function quadratic_assignment(array $A, array $B): array { return []; }

    public static function linear_sum_assignment(array $cost_matrix): array { return []; }

    public static function nnls(array $A, array $b): array { return []; }

    public static function isotonic_regression(array $x): array { return []; }

    public static function approx_fprime($xk, callable $f, $epsilon): array { return []; }

    public static function check_grad(callable $func, callable $grad, $x0): float { return 0.0; }

    public static function line_search(callable $f, callable $mygrad, $xk, $pk): array { return []; }

    public static function bracket(callable $f): array { return []; }

    public static function brent(callable $f): float { return 0.0; }

    public static function golden(callable $f): float { return 0.0; }

    public static function fminbound(callable $f, float $x1, float $x2): float { return 0.0; }

    public static function minimize_scalar(callable $f): array { return []; }

    public static function root_scalar(callable $f): array { return []; }

    public static function curve_fit(...$args)
    {
        return null;
    }

    public static function least_squares(...$args)
    {
        return null;
    }

    public static function leastsq(...$args)
    {
        return null;
    }

    public static function linprog_verbose_callback(...$args)
    {
        return null;
    }

    public static function lsq_linear(...$args)
    {
        return null;
    }

    public static function minimize(...$args)
    {
        return null;
    }

    public static function newton(...$args)
    {
        return null;
    }

    public static function root(...$args)
    {
        return null;
    }

    public static function rosen(...$args)
    {
        return null;
    }

    public static function rosen_der(...$args)
    {
        return null;
    }

    public static function rosen_hess(...$args)
    {
        return null;
    }

    public static function rosen_hess_prod(...$args)
    {
        return null;
    }

    public static function show_options(...$args)
    {
        return null;
    }
}
