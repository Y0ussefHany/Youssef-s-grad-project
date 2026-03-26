<?php
// Auth helpers — Code Vortex Library System
// All helpers return JSON responses (no redirects — frontend handles navigation)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Send a JSON response and exit */
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

/** Abort with 401 if not logged in */
function requireLoginAPI(): void {
    if (!isset($_SESSION['user_id'])) {
        jsonResponse(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً.'], 401);
    }
}

/** Abort with 403 if not admin */
function requireAdminAPI(): void {
    requireLoginAPI();
    if (!in_array($_SESSION['user_role'] ?? '', ['admin', 'superadmin'])) {
        jsonResponse(['success' => false, 'message' => 'صلاحيات المشرف مطلوبة.'], 403);
    }
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin', 'superadmin']);
}

function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'id'   => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role'],
    ];
}
