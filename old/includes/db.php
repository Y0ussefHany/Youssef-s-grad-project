<?php
// Database connection for Code Vortex Library System
// Uses MySQL via PDO

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'a251m2006');
define('DB_NAME', 'library_system');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<div style='font-family:Arial;color:red;padding:20px;'>
        ❌ فشل الاتصال بقاعدة البيانات: " . $e->getMessage() . "<br><br>
        Make sure MySQL is running and the database <b>library_system</b> exists.<br>
        Import <code>database/setup.sql</code> into MySQL first.
        </div>");
}
