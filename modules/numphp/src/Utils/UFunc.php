<?php

namespace NumPHP\Utils;

use NumPHP\Core\NDArray;
use NumPHP\Utils\Complex;

class UFunc
{
    public static function unary($a, callable $fn, ?string $outDType = null): NDArray
    {
        $data = ($a instanceof NDArray) ? $a->getData() : $a;
        $inType = ($a instanceof NDArray) ? $a->getDType() : Helpers::inferScalarType($a);
        $result = Helpers::mapUnary($data, $fn);
        $dtype = $outDType ?? $inType;
        $dtype = Helpers::normalizeDType($dtype);
        return new NDArray($result, $dtype);
    }

    public static function unaryOp($a, string $op): NDArray
    {
        $dtype = ($a instanceof NDArray) ? $a->getDType() : Helpers::inferScalarType($a);
        $dtype = Helpers::normalizeDType($dtype);
        $data = ($a instanceof NDArray) ? $a->getData() : $a;
        if ($dtype === 'complex') {
            switch ($op) {
                case 'abs':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::abs($x));
                    return new NDArray($result, 'float');
                case 'conj':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::conj($x));
                    return new NDArray($result, 'complex');
                case 'real':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::real($x));
                    return new NDArray($result, 'float');
                case 'imag':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::imag($x));
                    return new NDArray($result, 'float');
                case 'exp':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::exp($x));
                    return new NDArray($result, 'complex');
                case 'log':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::log($x));
                    return new NDArray($result, 'complex');
                case 'sin':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::sin($x));
                    return new NDArray($result, 'complex');
                case 'cos':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::cos($x));
                    return new NDArray($result, 'complex');
                case 'tan':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::tan($x));
                    return new NDArray($result, 'complex');
                case 'sinh':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::sinh($x));
                    return new NDArray($result, 'complex');
                case 'cosh':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::cosh($x));
                    return new NDArray($result, 'complex');
                case 'tanh':
                    $result = Helpers::mapUnaryComplex($data, fn($x) => Complex::tanh($x));
                    return new NDArray($result, 'complex');
                default:
                    $result = Helpers::mapUnaryComplex($data, fn($x) => $x);
                    return new NDArray($result, 'complex');
            }
        }
        switch ($op) {
            case 'neg':
                return self::unary($a, fn($x) => -$x);
            case 'pos':
                return self::unary($a, fn($x) => +$x);
            case 'abs':
                return self::unary($a, fn($x) => abs($x), 'float');
            default:
                return self::unary($a, fn($x) => $x);
        }
    }

    public static function binary($a, $b, callable $fn, string $kind = 'arith', ?string $outDType = null): NDArray
    {
        $dataA = ($a instanceof NDArray) ? $a->getData() : $a;
        $dataB = ($b instanceof NDArray) ? $b->getData() : $b;
        $typeA = ($a instanceof NDArray) ? $a->getDType() : Helpers::inferScalarType($a);
        $typeB = ($b instanceof NDArray) ? $b->getDType() : Helpers::inferScalarType($b);

        $result = Helpers::mapBinary($dataA, $dataB, $fn);
        $dtype = $outDType ?? Helpers::promoteDType($typeA, $typeB, $kind);
        $dtype = Helpers::normalizeDType($dtype);
        return new NDArray($result, $dtype);
    }

    public static function binaryOp($a, $b, string $op, string $kind = 'arith'): NDArray
    {
        $typeA = ($a instanceof NDArray) ? $a->getDType() : Helpers::inferScalarType($a);
        $typeB = ($b instanceof NDArray) ? $b->getDType() : Helpers::inferScalarType($b);
        $dtype = Helpers::promoteDType($typeA, $typeB, $kind);
        $dtype = Helpers::normalizeDType($dtype);

        if ($dtype === 'complex') {
            switch ($op) {
                case 'add':
                    $res = Helpers::mapBinaryComplex(
                        ($a instanceof NDArray) ? $a->getData() : $a,
                        ($b instanceof NDArray) ? $b->getData() : $b,
                        fn($x, $y) => Complex::add($x, $y)
                    );
                    return new NDArray($res, 'complex');
                case 'sub':
                    $res = Helpers::mapBinaryComplex(
                        ($a instanceof NDArray) ? $a->getData() : $a,
                        ($b instanceof NDArray) ? $b->getData() : $b,
                        fn($x, $y) => Complex::sub($x, $y)
                    );
                    return new NDArray($res, 'complex');
                case 'mul':
                    $res = Helpers::mapBinaryComplex(
                        ($a instanceof NDArray) ? $a->getData() : $a,
                        ($b instanceof NDArray) ? $b->getData() : $b,
                        fn($x, $y) => Complex::mul($x, $y)
                    );
                    return new NDArray($res, 'complex');
                case 'div':
                    $res = Helpers::mapBinaryComplex(
                        ($a instanceof NDArray) ? $a->getData() : $a,
                        ($b instanceof NDArray) ? $b->getData() : $b,
                        fn($x, $y) => Complex::div($x, $y)
                    );
                    return new NDArray($res, 'complex');
            }
        }

        switch ($op) {
            case 'add':
                return self::binary($a, $b, fn($x, $y) => $x + $y, $kind);
            case 'sub':
                return self::binary($a, $b, fn($x, $y) => $x - $y, $kind);
            case 'mul':
                return self::binary($a, $b, fn($x, $y) => $x * $y, $kind);
            case 'div':
                return self::binary($a, $b, fn($x, $y) => $x / $y, 'div', 'float');
            case 'pow':
                return self::binary($a, $b, fn($x, $y) => pow($x, $y), 'power');
            default:
                return self::binary($a, $b, fn($x, $y) => $x + $y, $kind);
        }
    }

    public static function reduce($a, callable $fn, $initial = null)
    {
        $data = ($a instanceof NDArray) ? $a->getData() : $a;
        $flat = [];
        Helpers::flatten($data, $flat);
        if (empty($flat)) return $initial;
        $acc = ($initial !== null) ? $initial : array_shift($flat);
        foreach ($flat as $v) {
            $acc = $fn($acc, $v);
        }
        return $acc;
    }

    public static function accumulate($a, callable $fn): NDArray
    {
        $data = ($a instanceof NDArray) ? $a->getData() : $a;
        $flat = [];
        Helpers::flatten($data, $flat);
        $out = [];
        $acc = null;
        foreach ($flat as $v) {
            $acc = ($acc === null) ? $v : $fn($acc, $v);
            $out[] = $acc;
        }
        return new NDArray($out);
    }

    public static function outer($a, $b, callable $fn): NDArray
    {
        $dataA = ($a instanceof NDArray) ? $a->getData() : $a;
        $dataB = ($b instanceof NDArray) ? $b->getData() : $b;
        $flatA = [];
        $flatB = [];
        Helpers::flatten($dataA, $flatA);
        Helpers::flatten($dataB, $flatB);
        $out = [];
        foreach ($flatA as $va) {
            $row = [];
            foreach ($flatB as $vb) {
                $row[] = $fn($va, $vb);
            }
            $out[] = $row;
        }
        return new NDArray($out);
    }
}
