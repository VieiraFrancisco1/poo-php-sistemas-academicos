<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $baseDir = __DIR__;
    $class = ltrim($class, '\\');
    $file = $baseDir . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
