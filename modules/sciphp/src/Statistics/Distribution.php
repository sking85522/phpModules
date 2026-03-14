<?php

namespace SciPHP\Statistics;

abstract class Distribution
{
    abstract public function pdf($x);
    abstract public function cdf($x);
}
