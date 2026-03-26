<?php
// Router for PHP built-in server
// Usage: php -S localhost:8000 router.php

$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . $uri;

// If the file exists on disk, serve it directly
if ($uri !== '/' && is_file($file)) {
    // For PHP files, require them so they execute
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        header('Content-Type: text/html; charset=UTF-8');
        require $file;
        return true;
    }
    // For static files (css, js, images), let PHP serve them
    return false;
}

// Default: redirect to login
header('Content-Type: text/html; charset=UTF-8');
require __DIR__ . '/public/index.php';
