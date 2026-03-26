<?php
// Database connection for Code Vortex Library System
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_system');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("<div style='font-family:Arial;color:red;padding:20px;'>
        ❌ فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error() . "
        </div>");
}

mysqli_set_charset($conn, 'utf8mb4');
?>
