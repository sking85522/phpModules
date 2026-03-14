<?php

namespace NumPHP\Indexing;

use NumPHP\Core\NDArray;
use NumPHP\Utils\Helpers;

class BooleanIndex
{
    public static function booleanIndex(NDArray $a, $mask): NDArray
    {
        $data = $a->getData();
        $maskData = ($mask instanceof NDArray) ? $mask->getData() : $mask;

        $flatData = [];
        Helpers::flatten($data, $flatData);
        $flatMask = [];
        Helpers::flatten($maskData, $flatMask);

        $out = [];
        $n = min(count($flatData), count($flatMask));
        for ($i = 0; $i < $n; $i++) {
            if ($flatMask[$i]) {
                $out[] = $flatData[$i];
            }
        }
        return new NDArray($out);
    }
}
