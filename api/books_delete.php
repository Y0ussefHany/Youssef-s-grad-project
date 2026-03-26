<?php
// API: Delete a book (admin only)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST only'], 405);
}

requireAdminAPI();

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id = (int)($input['book_id'] ?? 0);

if ($id <= 0) {
    jsonResponse(['success' => false, 'message' => 'معرف الكتاب غير صالح.'], 400);
}

// Delete related borrows first, then the book
$pdo->prepare("DELETE FROM borrow_records WHERE book_id = ?")->execute([$id]);
$stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
$stmt->execute([$id]);

if ($stmt->rowCount() === 0) {
    jsonResponse(['success' => false, 'message' => 'الكتاب غير موجود.'], 404);
}

jsonResponse(['success' => true, 'message' => 'تم حذف الكتاب بنجاح.']);
