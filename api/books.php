<?php
// API: Books — GET (list / single) | POST (add, admin only)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// ── GET: return books ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    requireLoginAPI();

    // Single book by id
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT id, title, author, category, quantity FROM books WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $book = $stmt->fetch();
        if (!$book) {
            jsonResponse(['success' => false, 'message' => 'الكتاب غير موجود.'], 404);
        }
        jsonResponse(['success' => true, 'book' => $book]);
    }

    // All books
    $books = $pdo->query("SELECT id, title, author, category, quantity FROM books ORDER BY id DESC")->fetchAll();
    jsonResponse(['success' => true, 'books' => $books]);
}

// ── POST: add a new book (admin) ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdminAPI();

    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    $title    = trim($input['title'] ?? '');
    $author   = trim($input['author'] ?? '');
    $category = trim($input['category'] ?? '');
    $quantity = (int)($input['quantity'] ?? 0);

    if ($title === '' || $author === '' || $category === '' || $quantity < 1) {
        jsonResponse(['success' => false, 'message' => 'يرجى ملء جميع الحقول بشكل صحيح.'], 400);
    }

    $stmt = $pdo->prepare("INSERT INTO books (title, author, category, quantity) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $author, $category, $quantity]);

    jsonResponse(['success' => true, 'message' => 'تمت إضافة الكتاب بنجاح!', 'id' => (int)$pdo->lastInsertId()]);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
