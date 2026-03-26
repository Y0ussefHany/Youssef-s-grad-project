<?php
// API: Logout
require_once __DIR__ . '/../includes/auth.php';

session_destroy();
jsonResponse(['success' => true, 'message' => 'تم تسجيل الخروج.']);
