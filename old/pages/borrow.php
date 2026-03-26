<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../includes/db.php';

$success = '';
$error   = '';

// Handle borrow form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id     = (int) $_POST['book_id'];
    $return_date = trim($_POST['return_date']);
    $user_id     = $_SESSION['user_id'];

    if ($book_id <= 0 || empty($return_date)) {
        $error = 'يرجى اختيار كتاب وتحديد تاريخ الإرجاع.';
    } elseif ($return_date <= date('Y-m-d')) {
        $error = 'تاريخ الإرجاع يجب أن يكون بعد اليوم.';
    } else {
        // Check book availability
        $stmt = $pdo->prepare("SELECT quantity, title FROM books WHERE id = ? AND quantity > 0");
        $stmt->execute([$book_id]);
        $book = $stmt->fetch();

        if (!$book) {
            $error = 'الكتاب المختار غير متاح حالياً أو لا يوجد.';
        } else {
            // Check if user already borrowed this book and not returned
            $dup = $pdo->prepare("SELECT id FROM borrow_records WHERE user_id=? AND book_id=? AND status='borrowed'");
            $dup->execute([$user_id, $book_id]);

            if ($dup->fetch()) {
                $error = 'لقد استعرت هذا الكتاب بالفعل ولم تقم بإعادته بعد.';
            } else {
                // Insert borrow record
                $borrow_date = date('Y-m-d');
                $ins = $pdo->prepare("INSERT INTO borrow_records (user_id, book_id, borrow_date, return_date, status) VALUES (?, ?, ?, ?, 'borrowed')");

                if ($ins->execute([$user_id, $book_id, $borrow_date, $return_date])) {
                    // Decrease quantity
                    $pdo->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?")->execute([$book_id]);
                    $success = 'تمت استعارة كتاب "' . htmlspecialchars($book['title']) . '" بنجاح! موعد الإرجاع: ' . $return_date;
                } else {
                    $error = 'حدث خطأ أثناء تسجيل الاستعارة.';
                }
            }
        }
    }
}

// Pre-select book from URL param (coming from books.php)
$preselect = isset($_GET['book_id']) ? (int) $_GET['book_id'] : 0;

// Fetch available books
$avail_books = $pdo->query("SELECT id, title, author, quantity FROM books WHERE quantity > 0 ORDER BY title ASC")->fetchAll();

// Fetch current user's borrows
$my_stmt = $pdo->prepare(
    "SELECT br.id, b.title, br.borrow_date, br.return_date, br.status
     FROM borrow_records br
     JOIN books b ON br.book_id = b.id
     WHERE br.user_id = ?
     ORDER BY br.borrow_date DESC");
$my_stmt->execute([$_SESSION['user_id']]);
$my_borrows = $my_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>استعارة كتاب - Code Vortex</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            margin-bottom: 15px;
            font-family: Arial, sans-serif;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .history-table, .history-table th, .history-table td {
            border: 1px solid #ddd;
        }
        .history-table th, .history-table td {
            padding: 10px;
            text-align: center;
        }
        .history-table th { background: #1e3a5f; color: white; }
        .history-table tr:nth-child(even) { background: #f9f9f9; }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge.borrowed  { background: #fff3cd; color: #856404; }
        .badge.returned  { background: #d4edda; color: #155724; }

        .section-divider {
            border: none;
            border-top: 2px solid #eee;
            margin: 30px 0 20px;
        }
    </style>
</head>
<body>

<header class="header">
    <div class="logo">
        <span class="icon">📚</span>
        <h1>Code Vortex</h1>
    </div>
    <nav class="nav-menu">
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon">☰</label>
        <ul>
            <li><a href="/pages/home.php">الرئيسية</a></li>
            <li><a href="/pages/books.php">الكتب</a></li>
            <li><a href="/pages/borrow.php">استعارة كتاب</a></li>
            <?php if (isAdmin()): ?>
                <li><a href="/pages/admin/books.php">إدارة الكتب</a></li>
            <?php endif; ?>
            <li><a href="/pages/logout.php">تسجيل الخروج</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>استعارة كتاب</h2>

    <?php if ($error): ?>
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">
            ✅ <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if (empty($avail_books)): ?>
        <p style="color:#888;text-align:center;">لا توجد كتب متاحة للاستعارة حالياً.</p>
    <?php else: ?>
    <form action="/pages/borrow.php" method="POST">

        <label>اختر الكتاب:</label>
        <select name="book_id" required>
            <option value="">-- اختر كتاباً --</option>
            <?php foreach ($avail_books as $b): ?>
                <option value="<?= $b['id'] ?>" <?= ($preselect === $b['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['title']) ?> — <?= htmlspecialchars($b['author']) ?>
                    (متاح: <?= $b['quantity'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>تاريخ الإرجاع المتوقع:</label>
        <input type="date" name="return_date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>

        <button type="submit">استعارة الكتاب</button>
    </form>
    <?php endif; ?>

    <!-- History -->
    <?php if (!empty($my_borrows)): ?>
    <hr class="section-divider">
    <h3 style="color:#1e3a5f;">سجل استعاراتي</h3>
    <table class="history-table">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الكتاب</th>
                <th>تاريخ الاستعارة</th>
                <th>موعد الإرجاع</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($my_borrows as $i => $record): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($record['title']) ?></td>
                <td><?= $record['borrow_date'] ?></td>
                <td><?= $record['return_date'] ?></td>
                <td>
                    <span class="badge <?= $record['status'] ?>">
                        <?= $record['status'] === 'borrowed' ? 'مستعار' : 'مُعاد' ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<footer class="footer">
    <p>Designed by <span class="name">Eng. Youssef Hany</span> &copy; 2026</p>
</footer>

</body>
</html>
