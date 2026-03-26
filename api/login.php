<?php
// API: Login
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST only'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$username = trim($input['username'] ?? '');
$password = $input['password'] ?? '';

if ($username === '' || $password === '') {
    jsonResponse(['success' => false, 'message' => 'يرجى ملء جميع الحقول.'], 400);
}

$stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE name = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse(['success' => false, 'message' => 'اسم المستخدم أو كلمة المرور غير صحيحة.'], 401);
}

$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_role'] = $user['role'];

jsonResponse([
    'success' => true,
    'user'    => [
        'id'   => $user['id'],
        'name' => $user['name'],
        'role' => $user['role'],
    ]
]);
