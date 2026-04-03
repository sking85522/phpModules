<?php

namespace NumPHP\Core;

use NumPHP\Utils\Helpers;

class NDArray
{
    private $data;
    private $shape;
    private $dtype;
    private $size;
    private $strides;
    private $base;
    private $isView = false;
    private $viewSlices = null;

    public function __construct($data, $dtype = null)
    {
        if (!is_array($data) && !is_numeric($data) && !is_bool($data) && !is_string($data)) {
            throw new \InvalidArgumentException("Data must be an array or a number.");
        }

        $this->data = $data;
        $this->shape = $this->calculateShape($data);
        $this->size = $this->calculateSize($this->shape);
        $this->strides = $this->calculateStrides($this->shape);
        $this->dtype = $dtype ?? $this->detectDType($data);
    }

    private function calculateShape($data)
    {
        if (!is_array($data) ) {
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

    private function calculateSize($shape)
    {
        if (empty($shape)) {
            return 1;
        }
        return array_product($shape);
    }

    private function calculateStrides(array $shape): array
    {
        $n = count($shape);
        if ($n === 0) return [];
        $strides = array_fill(0, $n, 1);
        for ($i = $n - 2; $i >= 0; $i--) {
            $strides[$i] = $strides[$i + 1] * $shape[$i + 1];
        }
        return $strides;
    }

    private function isHomogeneousArray(array $arr): bool {
        if (empty($arr)) return true;
        $firstType = gettype($arr[0]);
        foreach ($arr as $item) {
            if (gettype($item) !== $firstType) return false;
            if (is_array($item) && !$this->isHomogeneousArray($item)) return false;
        }
        return true;
    }

    private function detectDType($data)
    {
        return $this->inferType($data);
    }

    private function inferType($data)
    {
        if (is_array($data)) {
            $hasFloat = false;
            $hasInt = false;
            $hasBool = false;
            $hasString = false;
            $hasComplex = false;
            foreach ($data as $item) {
                if (is_array($item) && count($item) >= 2 && is_numeric($item[0]) && is_numeric($item[1])) {
                    $hasComplex = true;
                    continue;
                }
                $t = $this->inferType($item);
                if ($t === 'complex') $hasComplex = true;
                if ($t === 'float') $hasFloat = true;
                elseif ($t === 'int') $hasInt = true;
                elseif ($t === 'bool') $hasBool = true;
                elseif ($t === 'string') $hasString = true;
            }
            if ($hasComplex) return 'complex';
            if ($hasString) return 'string';
            if ($hasFloat) return 'float';
            if ($hasInt) return 'int';
            if ($hasBool) return 'bool';
            return 'mixed';
        }
        if (is_array($data) && count($data) >= 2 && is_numeric($data[0]) && is_numeric($data[1])) {
            return 'complex';
        }
        if (is_bool($data)) return 'bool';
        if (is_int($data)) return 'int';
        if (is_float($data)) return 'float';
        if (is_numeric($data)) {
            return (strpos((string)$data, '.') !== false) ? 'float' : 'int';
        }
        if (is_string($data)) return 'string';
        return 'mixed';
    }

    private function getFirstValue($data)
    {
        if (!is_array($data)) {
            return $data;
        }
        if (empty($data)) {
            return null;
        }
        $firstValue = $data[0];
        while (is_array($firstValue)) {
            if (empty($firstValue)) {
                return null;
            }
            $firstValue = $firstValue[0];
        }
        return $firstValue;
    }

    public function getData()
    {
        if ($this->isView && $this->base instanceof NDArray && $this->viewSlices !== null) {
            return $this->base->getSliceData($this->viewSlices);
        }
        return $this->data;
    }

    public function getShape()
    {
        return $this->shape;
    }

    public function getDType()
    {
        return $this->dtype;
    }

    public function getSize()
    {
        return $this->size;
    }

    public function getStrides(): array
    {
        return $this->strides;
    }

    public function isView(): bool
    {
        return $this->isView;
    }

    public function getBase()
    {
        return $this->base;
    }

    public function view(): NDArray
    {
        $v = new NDArray($this->data, $this->dtype);
        $v->data =& $this->data;
        $v->shape = $this->shape;
        $v->size = $this->size;
        $v->strides = $this->strides;
        $v->dtype = $this->dtype;
        $v->base = $this;
        $v->isView = true;
        $v->viewSlices = null;
        return $v;
    }

    public function setBase(NDArray $base): void
    {
        $this->base = $base;
        $this->isView = true;
    }

    public function ndim(): int
    {
        return count($this->shape);
    }

    public function setData($data): void
    {
        $this->data = $data;
        $this->shape = $this->calculateShape($data);
        $this->size = $this->calculateSize($this->shape);
        $this->strides = $this->calculateStrides($this->shape);
        $this->dtype = $this->detectDType($data);
    }

    public function __toString()
    {
        return '[' . implode(', ', $this->shape) . ']';
    }

    public function get($indices)
    {
        $data = $this->data;
        $idx = $this->normalizeIndices($indices);
        $result = $this->applyGet($data, $idx);
        if (is_array($result)) {
            $out = new NDArray($result);
            $out->setBase($this);
            $out->viewSlices = $idx;
            return $out;
        }
        return $result;
    }

    public function set($indices, $value): void
    {
        if ($this->isView && $this->base instanceof NDArray) {
            if ($this->viewSlices !== null) {
                $merged = $this->mergeSlices($this->viewSlices, $indices);
                $this->base->set($merged, $value);
            } else {
                $this->base->set($indices, $value);
            }
            $this->data =& $this->base->data;
            $this->shape = $this->base->shape;
            $this->size = $this->base->size;
            $this->strides = $this->base->strides;
            $this->dtype = $this->base->dtype;
            return;
        }
        $data = $this->data;
        $idx = $this->normalizeIndices($indices);
        $this->applySet($data, $idx, $value);
        $this->setData($data);
    }

    public function getSliceData($indices)
    {
        $idx = $this->normalizeIndices($indices);
        return $this->applyGet($this->data, $idx);
    }

    private function mergeSlices($baseIdx, $subIdx): array
    {
        if (!is_array($subIdx)) {
            $subIdx = [$subIdx];
        }
        return array_merge($baseIdx, $subIdx);
    }

    private function normalizeIndices($indices): array
    {
        $ndim = $this->ndim();
        if (!is_array($indices)) {
            $indices = [$indices];
        }

        $ELL = '...';
        $NEW = '__newaxis__';

        $out = [];
        $hasEllipsis = false;
        foreach ($indices as $idx) {
            if ($idx === $ELL) {
                $hasEllipsis = true;
                $out[] = $ELL;
            } else {
                $out[] = $idx;
            }
        }

        if ($hasEllipsis) {
            $countAxes = 0;
            foreach ($out as $idx) {
                if ($idx === $ELL) continue;
                if ($idx === $NEW) continue;
                $countAxes++;
            }
            $toFill = $ndim - $countAxes;
            $expanded = [];
            foreach ($out as $idx) {
                if ($idx === $ELL) {
                    for ($i = 0; $i < $toFill; $i++) {
                        $expanded[] = $this->fullSlice();
                    }
                } else {
                    $expanded[] = $idx;
                }
            }
            $out = $expanded;
        }

        $axesUsed = 0;
        foreach ($out as $idx) {
            if ($idx === $NEW) continue;
            $axesUsed++;
        }
        while ($axesUsed < $ndim) {
            $out[] = $this->fullSlice();
            $axesUsed++;
        }

        return $out;
    }

    private function fullSlice(): array
    {
        return ['start' => null, 'stop' => null, 'step' => 1];
    }

    private function applyGet($data, $indices)
    {
        if (empty($indices)) {
            return $data;
        }

        $first = array_shift($indices);
        if ($first === '__newaxis__') {
            return [$this->applyGet($data, $indices)];
        }

        $selected = $this->slice1d($data, $first);

        if (empty($indices)) {
            return $selected;
        }

        if ($this->isSlice($first) || is_array($first)) {
            if (!is_array($selected)) {
                return $selected;
            }
            $out = [];
            foreach ($selected as $item) {
                $out[] = $this->applyGet($item, $indices);
            }
            return $out;
        }

        return $this->applyGet($selected, $indices);
    }

    private function applySet(&$data, $indices, $value): void
    {
        if (empty($indices)) {
            $data = $value;
            return;
        }

        $first = array_shift($indices);
        if ($first === '__newaxis__') {
            $this->applySet($data, $indices, $value);
            return;
        }
        $targets = $this->expandIndices($data, $first);

        foreach ($targets as $idx) {
            if (!array_key_exists($idx, $data)) {
                continue;
            }
            if (empty($indices)) {
                $data[$idx] = $value;
            } else {
                $this->applySet($data[$idx], $indices, $value);
            }
        }
    }

    private function slice1d($arr, $index)
    {
        if (!is_array($arr)) {
            return $arr;
        }
        $len = count($arr);

        if ($index instanceof NDArray) {
            $index = $index->getData();
        }

        if ($this->isSlice($index)) {
            [$start, $stop, $step] = $this->normalizeSlice($index, $len);
            $out = [];
            if ($step > 0) {
                for ($i = $start; $i < $stop; $i += $step) {
                    if (array_key_exists($i, $arr)) $out[] = $arr[$i];
                }
            } else {
                for ($i = $start; $i > $stop; $i += $step) {
                    if (array_key_exists($i, $arr)) $out[] = $arr[$i];
                }
            }
            return $out;
        }

        if (is_array($index)) {
            $allBool = true;
            foreach ($index as $v) {
                if (!is_bool($v)) { $allBool = false; break; }
            }
            if ($allBool) {
                $out = [];
                $n = min(count($index), $len);
                for ($i = 0; $i < $n; $i++) {
                    if ($index[$i]) $out[] = $arr[$i];
                }
                return $out;
            }
            $out = [];
            foreach ($index as $idx) {
                $i = $this->normalizeIndex($idx, $len);
                if (array_key_exists($i, $arr)) $out[] = $arr[$i];
            }
            return $out;
        }

        $i = $this->normalizeIndex($index, $len);
        return $arr[$i] ?? null;
    }

    private function set1d(&$arr, $index, $value): void
    {
        if (!is_array($arr)) {
            $arr = $value;
            return;
        }
        $len = count($arr);
        if ($index instanceof NDArray) {
            $index = $index->getData();
        }
        $targets = $this->expandIndices($arr, $index);
        foreach ($targets as $i) {
            if (array_key_exists($i, $arr)) {
                $arr[$i] = $value;
            }
        }
    }

    private function expandIndices($arr, $index): array
    {
        $len = is_array($arr) ? count($arr) : 0;
        if ($index instanceof NDArray) {
            $index = $index->getData();
        }
        if ($this->isSlice($index)) {
            [$start, $stop, $step] = $this->normalizeSlice($index, $len);
            $out = [];
            if ($step > 0) {
                for ($i = $start; $i < $stop; $i += $step) $out[] = $i;
            } else {
                for ($i = $start; $i > $stop; $i += $step) $out[] = $i;
            }
            return $out;
        }
        if (is_array($index)) {
            $allBool = true;
            foreach ($index as $v) {
                if (!is_bool($v)) { $allBool = false; break; }
            }
            if ($allBool) {
                $out = [];
                $n = min(count($index), $len);
                for ($i = 0; $i < $n; $i++) {
                    if ($index[$i]) $out[] = $i;
                }
                return $out;
            }
            $out = [];
            foreach ($index as $idx) {
                $out[] = $this->normalizeIndex($idx, $len);
            }
            return $out;
        }
        return [$this->normalizeIndex($index, $len)];
    }

    private function normalizeIndex($index, int $len): int
    {
        $i = (int)$index;
        if ($i < 0) $i = $len + $i;
        return $i;
    }

    private function isSlice($index): bool
    {
        if (!is_array($index)) return false;
        if (array_key_exists('start', $index) || array_key_exists('stop', $index) || array_key_exists('step', $index)) {
            return true;
        }
        return count($index) === 3 || count($index) === 2;
    }

    private function normalizeSlice($slice, int $len): array
    {
        if (is_array($slice) && (array_key_exists('start', $slice) || array_key_exists('stop', $slice) || array_key_exists('step', $slice))) {
            $start = $slice['start'] ?? null;
            $stop = $slice['stop'] ?? null;
            $step = $slice['step'] ?? 1;
        } else {
            $start = $slice[0] ?? null;
            $stop = $slice[1] ?? null;
            $step = $slice[2] ?? 1;
        }
        $step = (int)$step;
        if ($step === 0) $step = 1;
        if ($start === null) $start = $step > 0 ? 0 : $len - 1;
        if ($stop === null) $stop = $step > 0 ? $len : -1;
        $start = $this->normalizeIndex($start, $len);
        if ($stop < 0) $stop = $len + $stop;
        return [$start, $stop, $step];
    }
}
