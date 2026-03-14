<?php

namespace NumPHP\Utils;

use NumPHP\Core\NDArray;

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
}
