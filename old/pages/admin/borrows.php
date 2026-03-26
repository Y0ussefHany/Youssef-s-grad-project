<?php
session_start();
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$success = '';
$error   = '';

// Handle return action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'return') {
    $record_id = (int) $_POST['record_id'];

    // Get the borrow record
    $stmt = $pdo->prepare("SELECT book_id, status FROM borrow_records WHERE id = ?");
    $stmt->execute([$record_id]);
    $record = $stmt->fetch();

    if (!$record) {
        $error = 'سجل الاستعارة غير موجود.';
    } elseif ($record['status'] === 'returned') {
        $error = 'هذا الكتاب تم إرجاعه بالفعل.';
    } else {
        // Mark as returned
        $pdo->prepare("UPDATE borrow_records SET status = 'returned' WHERE id = ?")->execute([$record_id]);
        // Increase book quantity
        $pdo->prepare("UPDATE books SET quantity = quantity + 1 WHERE id = ?")->execute([$record['book_id']]);
        $success = 'تم تسجيل إرجاع الكتاب بنجاح.';
    }
}

// Fetch all borrow records
$borrows = $pdo->query(
    "SELECT br.id, u.name AS user_name, b.title AS book_title,
            br.borrow_date, br.return_date, br.status
     FROM borrow_records br
     JOIN users u ON br.user_id = u.id
     JOIN books b ON br.book_id = b.id
     ORDER BY br.id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الاستعارات - Code Vortex</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        .container { width:90%; max-width:1000px; margin:40px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); text-align:center; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        table, th, td { border:1px solid #ddd; }
        th, td { padding:10px; text-align:center; }
        th { background:#1e3a5f; color:white; }
        tr:nth-child(even) { background:#f9f9f9; }
        tr:hover { background:#eaf3ff; }
        .badge { display:inline-block; padding:3px 12px; border-radius:20px; font-size:12px; font-weight:bold; }
        .badge.borrowed { background:#fff3cd; color:#856404; }
        .badge.returned { background:#d4edda; color:#155724; }
        .btn-return { display:inline-block; padding:5px 12px; background:#27ae60; color:white; border:none; border-radius:5px; cursor:pointer; font-size:12px; }
        .btn-return:hover { background:#219a52; }
        .msg-success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-bottom:15px; text-align:right; }
        .msg-error   { background:#f8d7da; color:#721c24; padding:10px; border-radius:6px; margin-bottom:15px; text-align:right; }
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
            <li><a href="/pages/admin/books.php">إدارة الكتب</a></li>
            <li><a href="/pages/admin/borrows.php">إدارة الاستعارات</a></li>
            <li><a href="/pages/logout.php">تسجيل الخروج</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>📋 إدارة الاستعارات (مشرف)</h2>

    <?php if ($success): ?>
        <div class="msg-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="msg-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (empty($borrows)): ?>
        <p style="color:#888;">لا توجد سجلات استعارة.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>المستخدم</th>
                <th>الكتاب</th>
                <th>تاريخ الاستعارة</th>
                <th>موعد الإرجاع</th>
                <th>الحالة</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($borrows as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['user_name']) ?></td>
                <td><?= htmlspecialchars($b['book_title']) ?></td>
                <td><?= $b['borrow_date'] ?></td>
                <td><?= $b['return_date'] ?></td>
                <td>
                    <span class="badge <?= $b['status'] ?>">
                        <?= $b['status'] === 'borrowed' ? 'مستعار' : 'مُعاد' ?>
                    </span>
                </td>
                <td>
                    <?php if ($b['status'] === 'borrowed'): ?>
                    <form action="/pages/admin/borrows.php" method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="return">
                        <input type="hidden" name="record_id" value="<?= $b['id'] ?>">
                        <button type="submit" class="btn-return">✅ تسجيل إرجاع</button>
                    </form>
                    <?php else: ?>
                        <span style="color:#888;">—</span>
                    <?php endif; ?>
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
