<?php

namespace SciPHP;

class Ndimage
{
    public static function convolve($input, $weights): array { return $input; }

    public static function convolve1d($input, $weights): array { return $input; }

    public static function correlate($input, $weights): array { return $input; }

    public static function correlate1d($input, $weights): array { return $input; }

    public static function gaussian_filter($input, float $sigma): array { return $input; }

    public static function gaussian_filter1d($input, float $sigma): array { return $input; }

    public static function gaussian_gradient_magnitude($input, float $sigma): array { return $input; }

    public static function gaussian_laplace($input, float $sigma): array { return $input; }

    public static function uniform_filter($input, $size): array { return $input; }

    public static function uniform_filter1d($input, $size): array { return $input; }

    public static function median_filter($input, $size): array { return $input; }

    public static function percentile_filter($input, float $percentile): array { return $input; }

    public static function rank_filter($input, int $rank): array { return $input; }

    public static function maximum_filter($input, $size): array { return $input; }

    public static function maximum_filter1d($input, $size): array { return $input; }

    public static function minimum_filter($input, $size): array { return $input; }

    public static function minimum_filter1d($input, $size): array { return $input; }

    public static function prewitt($input): array { return $input; }

    public static function sobel($input): array { return $input; }

    public static function laplace($input): array { return $input; }

    public static function generic_filter($input, callable $f): array { return $input; }

    public static function generic_filter1d($input, callable $f): array { return $input; }

    public static function generic_gradient_magnitude($input, callable $f): array { return $input; }

    public static function generic_laplace($input, callable $f): array { return $input; }

    public static function affine_transform($input, $matrix): array { return $input; }

    public static function geometric_transform($input, callable $f): array { return $input; }

    public static function map_coordinates($input, $coordinates): array { return $input; }

    public static function rotate($input, float $angle): array { return $input; }

    public static function shift($input, $shift): array { return $input; }

    public static function zoom($input, float $zoom): array { return $input; }

    public static function spline_filter($input): array { return $input; }

    public static function spline_filter1d($input): array { return $input; }

    public static function binary_closing($input): array { return $input; }

    public static function binary_dilation($input): array { return $input; }

    public static function binary_erosion($input): array { return $input; }

    public static function binary_fill_holes($input): array { return $input; }

    public static function binary_hit_or_miss($input): array { return $input; }

    public static function binary_opening($input): array { return $input; }

    public static function binary_propagation($input): array { return $input; }

    public static function black_tophat($input): array { return $input; }

    public static function white_tophat($input): array { return $input; }

    public static function grey_closing($input): array { return $input; }

    public static function grey_dilation($input): array { return $input; }

    public static function grey_erosion($input): array { return $input; }

    public static function grey_opening($input): array { return $input; }

    public static function morphological_gradient($input): array { return $input; }

    public static function morphological_laplace($input): array { return $input; }

    public static function generate_binary_structure(int $rank, int $connectivity): array { return []; }

    public static function iterate_structure($structure, int $iterations): array { return []; }

    public static function center_of_mass($input): array { return []; }

    public static function extrema($input): array { return []; }

    public static function find_objects($input): array { return []; }

    public static function histogram($input, float $min, float $max, int $bins): array { return []; }

    public static function label($input): array { return []; }

    public static function labeled_comprehension($input, $labels, callable $f): array { return []; }

    public static function maximum($input): float { return 0.0; }

    public static function maximum_position($input): array { return []; }

    public static function minimum($input): float { return 0.0; }

    public static function minimum_position($input): array { return []; }

    public static function mean($input): float { return 0.0; }

    public static function median($input): float { return 0.0; }

    public static function standard_deviation($input): float { return 0.0; }

    public static function variance($input): float { return 0.0; }

    public static function sum($input): float { return 0.0; }

    public static function sum_labels($input, $labels): array { return []; }

    public static function watershed_ift($input, $markers): array { return []; }

    public static function value_indices($input): array { return []; }

    public static function fourier_ellipsoid($input, $size): array { return $input; }

    public static function fourier_gaussian($input, float $sigma): array { return $input; }

    public static function fourier_shift($input, $shift): array { return $input; }

    public static function fourier_uniform($input, $size): array { return $input; }

    public static function distance_transform_bf(...$args)
    {
        return null;
    }

    public static function distance_transform_cdt(...$args)
    {
        return null;
    }

    public static function distance_transform_edt(...$args)
    {
        return null;
    }

    public static function vectorized_filter(...$args)
    {
        return null;
    }
}
