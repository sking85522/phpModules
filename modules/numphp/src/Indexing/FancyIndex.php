<?php

namespace NumPHP\Indexing;

use NumPHP\Core\NDArray;

class FancyIndex
{
    public static function fancyIndex(NDArray $a, $indices): NDArray
    {
        $data = $a->getData();
        $idx = ($indices instanceof NDArray) ? $indices->getData() : $indices;

        if (!is_array($idx)) {
            $idx = [$idx];
        }

        $out = [];
        foreach ($idx as $i) {
            $j = (int)$i;
            if ($j < 0) $j = count($data) + $j;
            if (array_key_exists($j, $data)) {
                $out[] = $data[$j];
            }
        }
        return new NDArray($out);
    }
}
