<?php

namespace NumPHP\Utils;

class Helpers
{
    public static function isComplexValue($v): bool
    {
        return is_array($v) && count($v) >= 2 && is_numeric($v[0]) && is_numeric($v[1]);
    }
    public static function normalizeDType(string $dtype): string
    {
        $dt = strtolower($dtype);
        if (in_array($dt, ['complex', 'complex64', 'complex128', 'complex256'], true)) return 'complex';
        if ($dt === 'bool' || $dt === 'boolean') return 'bool';
        if (in_array($dt, ['int', 'int8', 'int16', 'int32', 'int64', 'intc', 'intp', 'uint', 'uint8', 'uint16', 'uint32', 'uint64', 'uintc', 'uintp'], true)) {
            return 'int';
        }
        if (in_array($dt, ['float', 'float16', 'float32', 'float64', 'double', 'longdouble', 'half'], true)) {
            return 'float';
        }
        if (in_array($dt, ['str', 'string', 'bytes', 'bytes_'], true)) {
            return 'string';
        }
        return $dt;
    }

    public static function inferScalarType($value): string
    {
        if (is_array($value) && count($value) >= 2 && is_numeric($value[0]) && is_numeric($value[1])) {
            return 'complex';
        }
        if (is_bool($value)) return 'bool';
        if (is_int($value)) return 'int';
        if (is_float($value)) return 'float';
        if (is_numeric($value)) {
            return (strpos((string)$value, '.') !== false) ? 'float' : 'int';
        }
        if (is_string($value)) return 'string';
        return 'mixed';
    }

    public static function promoteDType(string $a, string $b, string $kind = 'arith'): string
    {
        $a = self::normalizeDType($a);
        $b = self::normalizeDType($b);

        if ($a === 'complex' || $b === 'complex') return 'complex';
        if ($kind === 'compare' || $kind === 'logical') return 'bool';
        if ($kind === 'bitwise') return 'int';
        if ($kind === 'div') return 'float';
        if ($kind === 'power') {
            if ($a === 'float' || $b === 'float') return 'float';
            return 'int';
        }
        if ($a === 'string' || $b === 'string') return 'string';
        if ($a === 'float' || $b === 'float') return 'float';
        if ($a === 'int' || $b === 'int') return 'int';
        if ($a === 'bool' && $b === 'bool') return 'bool';
        return 'mixed';
    }

    public static function castScalar($value, string $dtype)
    {
        $dt = self::normalizeDType($dtype);
        switch ($dt) {
            case 'bool':
                return (bool)$value;
            case 'int':
                return (int)$value;
            case 'float':
                return (float)$value;
            case 'string':
                return (string)$value;
            default:
                return $value;
        }
    }

    public static function castTo($data, string $dtype)
    {
        return self::mapUnary($data, function ($v) use ($dtype) {
            return self::castScalar($v, $dtype);
        });
    }
    public static function shapeOf($data): array
    {
        if (!is_array($data)) {
            return [];
        }
        $shape = [];
        $level = $data;
        while (is_array($level)) {
            $shape[] = count($level);
            $level = $level[0] ?? null;
        }
        return $shape;
    }

    public static function broadcastShape(array $shapeA, array $shapeB): array
    {
        $lenA = count($shapeA);
        $lenB = count($shapeB);
        $len = max($lenA, $lenB);
        $out = [];
        for ($i = 0; $i < $len; $i++) {
            $a = $shapeA[$lenA - 1 - $i] ?? 1;
            $b = $shapeB[$lenB - 1 - $i] ?? 1;
            if ($a !== $b && $a !== 1 && $b !== 1) {
                throw new \InvalidArgumentException(
                    sprintf("Shapes %s and %s are not broadcastable", json_encode($shapeA), json_encode($shapeB))
                );
            }
            $out[$len - 1 - $i] = max($a, $b);
        }
        ksort($out);
        return array_values($out);
    }

    private static function broadcastToShape($data, array $dataShape, array $targetShape)
    {
        if (empty($targetShape)) {
            return $data;
        }

        if (!is_array($data)) {
            return self::buildFilled($targetShape, $data);
        }

        if (empty($dataShape)) {
            return self::buildFilled($targetShape, $data);
        }

        $dataDim = $dataShape[0];
        $targetDim = $targetShape[0];
        $subDataShape = array_slice($dataShape, 1);
        $subTargetShape = array_slice($targetShape, 1);

        if ($dataDim !== $targetDim && $dataDim !== 1) {
            throw new \InvalidArgumentException(
                sprintf("Cannot broadcast dimension %d to %d", $dataDim, $targetDim)
            );
        }

        $out = [];
        if ($dataDim === 1 && $targetDim > 1) {
            if (empty($subDataShape)) {
                $first = is_array($data) ? ($data[0] ?? null) : $data;
                $bcast = self::broadcastToShape($first, $subDataShape, $subTargetShape);
            } else {
                $bcast = self::broadcastToShape($data, $subDataShape, $subTargetShape);
            }
            for ($i = 0; $i < $targetDim; $i++) {
                $out[] = $bcast;
            }
            return $out;
        }

        for ($i = 0; $i < $targetDim; $i++) {
            $val = is_array($data) ? ($data[$i] ?? null) : $data;
            $out[] = self::broadcastToShape($val, $subDataShape, $subTargetShape);
        }
        return $out;
    }

    public static function mapUnary($data, callable $fn)
    {
        if (is_array($data)) {
            $out = [];
            foreach ($data as $v) {
                $out[] = self::mapUnary($v, $fn);
            }
            return $out;
        }
        return $fn($data);
    }

    public static function mapBinary($a, $b, callable $fn)
    {
        $shapeA = self::shapeOf($a);
        $shapeB = self::shapeOf($b);
        $shape = self::broadcastShape($shapeA, $shapeB);
        $padA = array_merge(array_fill(0, count($shape) - count($shapeA), 1), $shapeA);
        $padB = array_merge(array_fill(0, count($shape) - count($shapeB), 1), $shapeB);
        $aB = self::broadcastToShape($a, $padA, $shape);
        $bB = self::broadcastToShape($b, $padB, $shape);
        return self::mapBinarySameShape($aB, $bB, $fn);
    }

    private static function mapBinarySameShape($a, $b, callable $fn)
    {
        if (is_array($a)) {
            $out = [];
            $n = count($a);
            for ($i = 0; $i < $n; $i++) {
                $out[] = self::mapBinarySameShape($a[$i], $b[$i], $fn);
            }
            return $out;
        }
        return $fn($a, $b);
    }

    public static function mapUnaryComplex($data, callable $fn)
    {
        if (self::isComplexValue($data)) {
            return $fn($data);
        }
        if (is_array($data)) {
            $out = [];
            foreach ($data as $v) {
                $out[] = self::mapUnaryComplex($v, $fn);
            }
            return $out;
        }
        return $fn([$data, 0.0]);
    }

    public static function mapBinaryComplex($a, $b, callable $fn)
    {
        if (self::isComplexValue($a) || self::isComplexValue($b)) {
            return $fn($a, $b);
        }
        if (is_array($a)) {
            $out = [];
            $n = count($a);
            for ($i = 0; $i < $n; $i++) {
                $out[] = self::mapBinaryComplex($a[$i], $b[$i], $fn);
            }
            return $out;
        }
        return $fn($a, $b);
    }

    public static function flatten($data, array &$out): void
    {
        if (is_array($data)) {
            foreach ($data as $v) {
                self::flatten($v, $out);
            }
            return;
        }
        $out[] = $data;
    }

    public static function buildFilled(array $shape, $value)
    {
        if (empty($shape)) {
            return $value;
        }
        $dim = array_shift($shape);
        $out = [];
        for ($i = 0; $i < $dim; $i++) {
            $out[] = self::buildFilled($shape, $value);
        }
        return $out;
    }
}
