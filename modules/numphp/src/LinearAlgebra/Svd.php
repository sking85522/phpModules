<?php

namespace NumPHP\LinearAlgebra;

use NumPHP\Core\NDArray;

class Svd
{
    /**
     * Compute the singular value decomposition for 2x2 matrices.
     *
     * @param NDArray $a
     * @return array{0: NDArray, 1: NDArray, 2: NDArray}
     */
    public static function svd(NDArray $a): array
    {
        $data = $a->getData();
        if (!is_array($data) || !is_array($data[0] ?? null)) {
            throw new \InvalidArgumentException("svd expects a 2-D array.");
        }

        $rows = count($data);
        $cols = count($data[0]);
        if ($rows !== 2 || $cols !== 2) {
            return self::svdGeneral($data);
        }

        $a11 = $data[0][0];
        $a12 = $data[0][1];
        $a21 = $data[1][0];
        $a22 = $data[1][1];

        // Compute A^T A
        $ata11 = $a11 * $a11 + $a21 * $a21;
        $ata12 = $a11 * $a12 + $a21 * $a22;
        $ata22 = $a12 * $a12 + $a22 * $a22;

        // Eigen decomposition of A^T A (2x2 symmetric)
        $trace = $ata11 + $ata22;
        $det = $ata11 * $ata22 - $ata12 * $ata12;
        $disc = $trace * $trace - 4 * $det;
        if ($disc < 0) {
            $disc = 0;
        }
        $sqrtDisc = sqrt($disc);
        $lambda1 = ($trace + $sqrtDisc) / 2;
        $lambda2 = ($trace - $sqrtDisc) / 2;

        $sigma1 = sqrt(max(0, $lambda1));
        $sigma2 = sqrt(max(0, $lambda2));

        $v1 = self::eigenvectorSym2x2($ata11, $ata12, $ata22, $lambda1);
        $v2 = self::eigenvectorSym2x2($ata11, $ata12, $ata22, $lambda2);

        // Order by descending singular values
        if ($sigma2 > $sigma1) {
            [$sigma1, $sigma2] = [$sigma2, $sigma1];
            [$v1, $v2] = [$v2, $v1];
        }

        $V = [[$v1[0], $v2[0]], [$v1[1], $v2[1]]];

        // Compute U = A V Sigma^{-1}
        $U = [[0, 0], [0, 0]];
        $sigmas = [$sigma1, $sigma2];
        for ($k = 0; $k < 2; $k++) {
            $sigma = $sigmas[$k];
            if ($sigma == 0) {
                $U[0][$k] = 0;
                $U[1][$k] = 0;
                continue;
            }
            $vk0 = $V[0][$k];
            $vk1 = $V[1][$k];
            $u0 = ($a11 * $vk0 + $a12 * $vk1) / $sigma;
            $u1 = ($a21 * $vk0 + $a22 * $vk1) / $sigma;
            $norm = sqrt($u0 * $u0 + $u1 * $u1);
            if ($norm == 0) {
                $U[0][$k] = 0;
                $U[1][$k] = 0;
            } else {
                $U[0][$k] = $u0 / $norm;
                $U[1][$k] = $u1 / $norm;
            }
        }

        $Uarr = new NDArray($U);
        $Sarr = new NDArray([$sigma1, $sigma2]);
        $Vtarr = new NDArray([[ $V[0][0], $V[1][0] ], [ $V[0][1], $V[1][1] ]]);

        return [$Uarr, $Sarr, $Vtarr];
    }

    private static function svdGeneral(array $A): array
    {
        $m = count($A);
        $n = count($A[0]);
        $At = \NumPHP\LinearAlgebra\Transpose::transpose(new NDArray($A))->getData();
        $AtA = self::matmul($At, $A);
        [$vals, $vecs] = \NumPHP\LinearAlgebra\Eig::eig(new NDArray($AtA));
        $eigvals = $vals->getData();
        $V = $vecs->getData();

        $sigmas = [];
        foreach ($eigvals as $v) {
            $sigmas[] = sqrt(max(0, $v));
        }

        // sort by sigma desc
        $idx = range(0, count($sigmas) - 1);
        array_multisort($sigmas, SORT_DESC, $idx);

        $S = array_fill(0, count($sigmas), 0.0);
        $Vsorted = array_fill(0, $n, array_fill(0, $n, 0.0));
        for ($k = 0; $k < count($sigmas); $k++) {
            $S[$k] = $sigmas[$k];
            $src = $idx[$k];
            for ($i = 0; $i < $n; $i++) {
                $Vsorted[$i][$k] = $V[$i][$src] ?? 0.0;
            }
        }

        // U = A V Sigma^{-1}
        $U = array_fill(0, $m, array_fill(0, $n, 0.0));
        for ($k = 0; $k < $n; $k++) {
            $sigma = $S[$k] ?? 0.0;
            if ($sigma == 0.0) continue;
            for ($i = 0; $i < $m; $i++) {
                $sum = 0.0;
                for ($j = 0; $j < $n; $j++) {
                    $sum += $A[$i][$j] * $Vsorted[$j][$k];
                }
                $U[$i][$k] = $sum / $sigma;
            }
        }

        return [new NDArray($U), new NDArray($S), new NDArray(self::transpose2d($Vsorted))];
    }

    private static function matmul(array $A, array $B): array
    {
        $m = count($A);
        $k = count($A[0]);
        $n = count($B[0]);
        $out = [];
        for ($i = 0; $i < $m; $i++) {
            $row = array_fill(0, $n, 0.0);
            for ($j = 0; $j < $n; $j++) {
                $sum = 0.0;
                for ($t = 0; $t < $k; $t++) {
                    $sum += $A[$i][$t] * $B[$t][$j];
                }
                $row[$j] = $sum;
            }
            $out[] = $row;
        }
        return $out;
    }

    private static function transpose2d(array $A): array
    {
        $m = count($A);
        $n = count($A[0]);
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $row = [];
            for ($j = 0; $j < $m; $j++) {
                $row[] = $A[$j][$i];
            }
            $out[] = $row;
        }
        return $out;
    }

    private static function eigenvectorSym2x2($a11, $a12, $a22, $lambda): array
    {
        if ($a12 != 0) {
            $v = [$a12, $lambda - $a11];
        } else {
            $v = [1, 0];
        }
        $norm = sqrt($v[0] * $v[0] + $v[1] * $v[1]);
        if ($norm == 0) {
            return [1, 0];
        }
        return [$v[0] / $norm, $v[1] / $norm];
    }
}
