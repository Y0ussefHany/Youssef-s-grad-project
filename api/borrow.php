<?php
// API: Borrow — GET (my borrows) | POST (borrow a book)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLoginAPI();

// ── GET: current user's borrow history ───────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare(
        "SELECT br.id, b.title, b.author, br.borrow_date, br.return_date, br.status
         FROM borrow_records br
         JOIN books b ON br.book_id = b.id
         WHERE br.user_id = ?
         ORDER BY br.borrow_date DESC"
    );
    $stmt->execute([$_SESSION['user_id']]);
    jsonResponse(['success' => true, 'borrows' => $stmt->fetchAll()]);
}

// ── POST: borrow a book ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    $book_id     = (int)($input['book_id'] ?? 0);
    $return_date = trim($input['return_date'] ?? '');
    $user_id     = $_SESSION['user_id'];

    if ($book_id <= 0 || $return_date === '') {
        jsonResponse(['success' => false, 'message' => 'يرجى اختيار كتاب وتحديد تاريخ الإرجاع.'], 400);
    }

    if ($return_date <= date('Y-m-d')) {
        jsonResponse(['success' => false, 'message' => 'تاريخ الإرجاع يجب أن يكون بعد اليوم.'], 400);
    }

    // Check availability
    $stmt = $pdo->prepare("SELECT quantity, title FROM books WHERE id = ? AND quantity > 0");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();

    if (!$book) {
        jsonResponse(['success' => false, 'message' => 'الكتاب المختار غير متاح حالياً أو لا يوجد.'], 400);
    }

    // Check if already borrowed and not returned
    $dup = $pdo->prepare("SELECT id FROM borrow_records WHERE user_id=? AND book_id=? AND status='borrowed'");
    $dup->execute([$user_id, $book_id]);
    if ($dup->fetch()) {
        jsonResponse(['success' => false, 'message' => 'لقد استعرت هذا الكتاب بالفعل ولم تقم بإعادته بعد.'], 409);
    }

    // Insert borrow record
    $borrow_date = date('Y-m-d');
    $ins = $pdo->prepare("INSERT INTO borrow_records (user_id, book_id, borrow_date, return_date, status) VALUES (?, ?, ?, ?, 'borrowed')");
    $ins->execute([$user_id, $book_id, $borrow_date, $return_date]);

    // Decrease quantity
    $pdo->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?")->execute([$book_id]);

    jsonResponse([
        'success' => true,
        'message' => 'تمت استعارة كتاب "' . $book['title'] . '" بنجاح! موعد الإرجاع: ' . $return_date
    ]);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
