<?php
// API: Admin — manage all borrow records
// GET  → list all borrows
// POST → mark a borrow as returned
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireAdminAPI();

// ── GET: all borrow records ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $borrows = $pdo->query(
        "SELECT br.id, u.name AS user_name, b.title AS book_title,
                br.borrow_date, br.return_date, br.status
         FROM borrow_records br
         JOIN users u ON br.user_id = u.id
         JOIN books b ON br.book_id = b.id
         ORDER BY br.id DESC"
    )->fetchAll();

    jsonResponse(['success' => true, 'borrows' => $borrows]);
}

// ── POST: mark returned ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $record_id = (int)($input['record_id'] ?? 0);

    if ($record_id <= 0) {
        jsonResponse(['success' => false, 'message' => 'معرف السجل غير صالح.'], 400);
    }

    $stmt = $pdo->prepare("SELECT book_id, status FROM borrow_records WHERE id = ?");
    $stmt->execute([$record_id]);
    $record = $stmt->fetch();

    if (!$record) {
        jsonResponse(['success' => false, 'message' => 'سجل الاستعارة غير موجود.'], 404);
    }

    if ($record['status'] === 'returned') {
        jsonResponse(['success' => false, 'message' => 'هذا الكتاب تم إرجاعه بالفعل.'], 409);
    }

    $pdo->prepare("UPDATE borrow_records SET status = 'returned' WHERE id = ?")->execute([$record_id]);
    $pdo->prepare("UPDATE books SET quantity = quantity + 1 WHERE id = ?")->execute([$record['book_id']]);

    jsonResponse(['success' => true, 'message' => 'تم تسجيل إرجاع الكتاب بنجاح.']);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
