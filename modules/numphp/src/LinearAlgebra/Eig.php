<?php

namespace NumPHP\LinearAlgebra;

use NumPHP\Core\NDArray;

class Eig
{
    /**
     * Compute eigenvalues and right eigenvectors for 2x2 matrices.
     *
     * @param NDArray $a
     * @return array{0: NDArray, 1: NDArray}
     */
    public static function eig(NDArray $a): array
    {
        $data = $a->getData();
        if (!is_array($data) || !is_array($data[0] ?? null)) {
            throw new \InvalidArgumentException("eig expects a 2-D array.");
        }

        $rows = count($data);
        $cols = count($data[0]);
        if ($rows !== $cols) {
            throw new \InvalidArgumentException("eig requires a square matrix.");
        }

        if ($rows === 1) {
            return [new NDArray([$data[0][0]]), new NDArray([[1]])];
        }

        if ($rows !== 2) {
            return self::eigQR($data, 200, 1e-10);
        }

        $a11 = $data[0][0];
        $a12 = $data[0][1];
        $a21 = $data[1][0];
        $a22 = $data[1][1];

        $trace = $a11 + $a22;
        $det = ($a11 * $a22) - ($a12 * $a21);
        $disc = $trace * $trace - 4 * $det;
        if ($disc < 0) {
            $disc = 0;
        }
        $sqrtDisc = sqrt($disc);
        $lambda1 = ($trace + $sqrtDisc) / 2;
        $lambda2 = ($trace - $sqrtDisc) / 2;

        $v1 = self::eigenvector2x2($a11, $a12, $a21, $a22, $lambda1);
        $v2 = self::eigenvector2x2($a11, $a12, $a21, $a22, $lambda2);

        $values = new NDArray([$lambda1, $lambda2]);
        $vectors = new NDArray([[$v1[0], $v2[0]], [$v1[1], $v2[1]]]);
        return [$values, $vectors];
    }

    private static function eigQR(array $data, int $iters, float $tol): array
    {
        $n = count($data);
        $A = $data;
        $Qtotal = self::identity($n);
        for ($k = 0; $k < $iters; $k++) {
            [$Q, $R] = \NumPHP\LinearAlgebra\Qr::qr(new NDArray($A));
            $Qd = $Q->getData();
            $Rd = $R->getData();
            $A = self::matmul($Rd, $Qd);
            $Qtotal = self::matmul($Qtotal, $Qd);
            if (self::offDiagNorm($A) < $tol) {
                break;
            }
        }
        $vals = [];
        for ($i = 0; $i < $n; $i++) {
            $vals[] = $A[$i][$i];
        }
        return [new NDArray($vals), new NDArray($Qtotal)];
    }

    private static function identity(int $n): array
    {
        $I = [];
        for ($i = 0; $i < $n; $i++) {
            $row = array_fill(0, $n, 0.0);
            $row[$i] = 1.0;
            $I[] = $row;
        }
        return $I;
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

    private static function offDiagNorm(array $A): float
    {
        $n = count($A);
        $sum = 0.0;
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) continue;
                $sum += $A[$i][$j] * $A[$i][$j];
            }
        }
        return sqrt($sum);
    }

    private static function eigenvector2x2($a11, $a12, $a21, $a22, $lambda): array
    {
        if ($a12 != 0) {
            $v = [$a12, $lambda - $a11];
        } elseif ($a21 != 0) {
            $v = [$lambda - $a22, $a21];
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
