<?php
// Router for PHP built-in server
// Usage: php -S localhost:8000 router.php

$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . $uri;

// Root → redirect to login page
if ($uri === '/') {
    header('Location: /public/login.html');
    return true;
}

// If the file exists on disk, serve it
if (is_file($file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    // Execute PHP files (API endpoints)
    if ($ext === 'php') {
        header('Content-Type: application/json; charset=utf-8');
        require $file;
        return true;
    }

    // HTML files — set proper charset
    if ($ext === 'html') {
        header('Content-Type: text/html; charset=utf-8');
        readfile($file);
        return true;
    }

    // CSS files
    if ($ext === 'css') {
        header('Content-Type: text/css; charset=utf-8');
        readfile($file);
        return true;
    }

    // JS files
    if ($ext === 'js') {
        header('Content-Type: application/javascript; charset=utf-8');
        readfile($file);
        return true;
    }

    // Everything else — let PHP built-in server handle it
    return false;
}

// File not found → redirect to login
header('Location: /public/login.html');
return true;
