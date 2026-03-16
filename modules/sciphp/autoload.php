<?php

spl_autoload_register(function ($class) {
    $prefix = 'SciPHP\\';
    $base_dir = __DIR__ . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
        return;
    }

    // Category folder fallback: src/<Class>/<Class>.php
    $cat_file = $base_dir . $relative_class . '/' . $relative_class . '.php';
    if (file_exists($cat_file)) {
        require $cat_file;
        return;
    }

    // Fallback for top-level classes kept outside src/
    $fallback = __DIR__ . '/' . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($fallback)) {
        require $fallback;
    }
});
