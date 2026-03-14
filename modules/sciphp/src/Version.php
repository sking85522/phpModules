<?php

namespace SciPHP;

class Version
{
    public static function get(): string
    {
        return defined('SCIPHP_VERSION') ? SCIPHP_VERSION : '0.1.0';
    }
}
