<?php

namespace SciPHP;

use NumPHP\NumPHP as np;
use NumPHP\Core\NDArray;

class Sparse
{
    private static function to_array($x): array
    {
        if ($x instanceof NDArray) return $x->getData();
        return (array)$x;
    }

    public static function block_array(...$args)
    {
        $blocks = $args[0] ?? [];
        $rows = count($blocks);
        if ($rows === 0) return np::array([]);
        $row_arrays = [];
        foreach ($blocks as $row) {
            $row_data = [];
            foreach ($row as $blk) {
                $row_data[] = self::to_array($blk);
            }
            $row_arrays[] = $row_data;
        }
        // simple bmat
        return self::bmat($row_arrays);
    }

    public static function block_diag(...$args)
    {
        return Linalg::block_diag(...$args);
    }

    public static function bmat(...$args)
    {
        $blocks = $args[0] ?? [];
        $row_count = count($blocks);
        if ($row_count === 0) return np::array([]);
        $row_heights = [];
        $col_widths = [];
        foreach ($blocks as $i => $row) {
            $h = 0;
            foreach ($row as $j => $blk) {
                $arr = self::to_array($blk);
                $h = max($h, count($arr));
                $w = count($arr[0] ?? []);
                $col_widths[$j] = max($col_widths[$j] ?? 0, $w);
            }
            $row_heights[$i] = $h;
        }
        $total_h = array_sum($row_heights);
        $total_w = array_sum($col_widths);
        $res = array_fill(0, $total_h, array_fill(0, $total_w, 0.0));
        $r0 = 0;
        foreach ($blocks as $i => $row) {
            $c0 = 0;
            foreach ($row as $j => $blk) {
                $arr = self::to_array($blk);
                $h = count($arr); $w = count($arr[0] ?? []);
                for ($r = 0; $r < $h; $r++) {
                    for ($c = 0; $c < $w; $c++) {
                        $res[$r0 + $r][$c0 + $c] = $arr[$r][$c];
                    }
                }
                $c0 += $col_widths[$j] ?? 0;
            }
            $r0 += $row_heights[$i] ?? 0;
        }
        return np::array($res);
    }

    public static function diags(...$args)
    {
        $diagonals = $args[0] ?? [];
        $offsets = $args[1] ?? 0;
        $shape = $args[2] ?? null;
        if (!is_array($diagonals) || (is_array($diagonals) && !is_array($diagonals[0] ?? null))) {
            $diagonals = [$diagonals];
        }
        if (!is_array($offsets)) $offsets = [$offsets];
        $n = $shape[0] ?? count($diagonals[0] ?? []);
        $m = $shape[1] ?? $n;
        $res = array_fill(0, $n, array_fill(0, $m, 0.0));
        foreach ($diagonals as $k => $diag) {
            $off = $offsets[$k] ?? 0;
            for ($i = 0; $i < count($diag); $i++) {
                $r = $i;
                $c = $i + $off;
                if ($off < 0) { $r = $i - $off; $c = $i; }
                if ($r >= 0 && $r < $n && $c >= 0 && $c < $m) $res[$r][$c] = $diag[$i];
            }
        }
        return np::array($res);
    }

    public static function diags_array(...$args)
    {
        return self::diags(...$args);
    }

    public static function expand_dims(...$args)
    {
        return np::expand_dims(...$args);
    }

    public static function eye(...$args)
    {
        return np::eye(...$args);
    }

    public static function eye_array(...$args)
    {
        return np::eye(...$args);
    }

    public static function find(...$args)
    {
        $a = self::to_array($args[0] ?? []);
        $rows = count($a); $cols = $rows ? count($a[0]) : 0;
        $row = []; $col = []; $data = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                if ($a[$i][$j] != 0) { $row[] = $i; $col[] = $j; $data[] = $a[$i][$j]; }
            }
        }
        return [$row, $col, $data];
    }

    public static function get_index_dtype(...$args)
    {
        return 'int';
    }

    public static function hstack(...$args)
    {
        return np::hstack(...$args);
    }

    public static function identity(...$args)
    {
        return np::identity(...$args);
    }

    public static function issparse(...$args)
    {
        $x = $args[0] ?? null;
        return is_array($x) && isset($x['data'], $x['indices'], $x['indptr']);
    }

    public static function isspmatrix(...$args)
    {
        return self::issparse(...$args);
    }

    public static function isspmatrix_bsr(...$args)
    {
        return false;
    }

    public static function isspmatrix_coo(...$args)
    {
        return self::issparse(...$args);
    }

    public static function isspmatrix_csc(...$args)
    {
        return self::issparse(...$args);
    }

    public static function isspmatrix_csr(...$args)
    {
        return self::issparse(...$args);
    }

    public static function isspmatrix_dia(...$args)
    {
        return self::issparse(...$args);
    }

    public static function isspmatrix_dok(...$args)
    {
        return false;
    }

    public static function isspmatrix_lil(...$args)
    {
        return false;
    }

    public static function kron(...$args)
    {
        return np::kron(...$args);
    }

    public static function kronsum(...$args)
    {
        $a = $args[0] ?? [];
        $b = $args[1] ?? [];
        $Ia = np::identity(count(self::to_array($a)))->getData();
        $Ib = np::identity(count(self::to_array($b)))->getData();
        $A = np::array($a);
        $B = np::array($b);
        $k1 = np::kron($A, np::array($Ib));
        $k2 = np::kron(np::array($Ia), $B);
        return $k1->add($k2);
    }

    public static function load_npz(...$args)
    {
        return [];
    }

    public static function permute_dims(...$args)
    {
        return np::swapaxes(...$args);
    }

    public static function rand(...$args)
    {
        return np::rand(...$args);
    }

    public static function random(...$args)
    {
        return np::rand(...$args);
    }

    public static function random_array(...$args)
    {
        return np::rand(...$args);
    }

    public static function safely_cast_index_arrays(...$args)
    {
        return $args;
    }

    public static function save_npz(...$args)
    {
        return false;
    }

    public static function spdiags(...$args)
    {
        return self::diags(...$args);
    }

    public static function swapaxes(...$args)
    {
        return np::swapaxes(...$args);
    }

    public static function tril(...$args)
    {
        return np::tril(...$args);
    }

    public static function triu(...$args)
    {
        return np::triu(...$args);
    }

    public static function vstack(...$args)
    {
        return np::vstack(...$args);
    }
}
