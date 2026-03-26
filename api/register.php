<?php
// API: Register
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST only'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$username = trim($input['username'] ?? '');
$email    = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    jsonResponse(['success' => false, 'message' => 'يرجى ملء جميع الحقول.'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success' => false, 'message' => 'البريد الإلكتروني غير صحيح.'], 400);
}

if (strlen($password) < 6) {
    jsonResponse(['success' => false, 'message' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.'], 400);
}

// Check duplicates
$stmt = $pdo->prepare("SELECT id FROM users WHERE name = ? OR email = ?");
$stmt->execute([$username, $email]);
if ($stmt->fetch()) {
    jsonResponse(['success' => false, 'message' => 'اسم المستخدم أو البريد الإلكتروني مستخدم بالفعل.'], 409);
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$ins = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
$ins->execute([$username, $email, $hashed]);

jsonResponse(['success' => true, 'message' => 'تم إنشاء الحساب بنجاح!']);
