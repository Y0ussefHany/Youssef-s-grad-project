<?php
// API: Update a book (admin only)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST only'], 405);
}

requireAdminAPI();

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$id       = (int)($input['id'] ?? 0);
$title    = trim($input['title'] ?? '');
$author   = trim($input['author'] ?? '');
$category = trim($input['category'] ?? '');
$quantity = (int)($input['quantity'] ?? -1);

if ($id <= 0 || $title === '' || $author === '' || $category === '' || $quantity < 0) {
    jsonResponse(['success' => false, 'message' => 'يرجى ملء جميع الحقول بشكل صحيح.'], 400);
}

$stmt = $pdo->prepare("UPDATE books SET title=?, author=?, category=?, quantity=? WHERE id=?");
$stmt->execute([$title, $author, $category, $quantity, $id]);

if ($stmt->rowCount() === 0) {
    jsonResponse(['success' => false, 'message' => 'الكتاب غير موجود أو لم يتم تغيير أي بيانات.'], 404);
}

jsonResponse(['success' => true, 'message' => 'تم تحديث بيانات الكتاب بنجاح!']);
