<?php
session_start();
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$success = '';
$error   = '';

// Handle Add Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'add') {
        $title    = trim($_POST['title']);
        $author   = trim($_POST['author']);
        $category = trim($_POST['category']);
        $quantity = (int) $_POST['quantity'];

        if (empty($title) || empty($author) || empty($category) || $quantity < 1) {
            $error = 'يرجى ملء جميع الحقول بشكل صحيح.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO books (title, author, category, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $author, $category, $quantity]);
            $success = 'تمت إضافة الكتاب "' . htmlspecialchars($title) . '" بنجاح!';
        }
    }

    if ($_POST['action'] === 'delete') {
        $id = (int) $_POST['book_id'];
        $pdo->prepare("DELETE FROM borrow_records WHERE book_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
        $success = 'تم حذف الكتاب بنجاح.';
    }
}

// Fetch all books
$books = $pdo->query("SELECT id, title, author, category, quantity FROM books ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الكتب - Code Vortex</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        .container { width:90%; max-width:1000px; margin:40px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); }
        .add-form { background:#f8f9fa; padding:20px; border-radius:8px; margin-bottom:25px; }
        .add-form h3 { margin-top:0; color:#1e3a5f; }
        .add-form input, .add-form select { width:100%; padding:10px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; box-sizing:border-box; font-size:14px; }
        .add-form button { width:100%; padding:10px; background:#27ae60; color:white; border:none; border-radius:6px; font-size:16px; cursor:pointer; }
        .add-form button:hover { background:#219a52; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        table, th, td { border:1px solid #ddd; }
        th, td { padding:10px; text-align:center; }
        th { background:#1e3a5f; color:white; }
        tr:nth-child(even) { background:#f9f9f9; }
        tr:hover { background:#eaf3ff; }
        .btn-edit, .btn-delete { display:inline-block; padding:5px 12px; border-radius:5px; color:white; text-decoration:none; font-size:12px; border:none; cursor:pointer; }
        .btn-edit { background:#3498db; }
        .btn-edit:hover { background:#2980b9; }
        .btn-delete { background:#e74c3c; }
        .btn-delete:hover { background:#c0392b; }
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
            <li><a href="/pages/borrow.php">استعارة كتاب</a></li>
            <li><a href="/pages/admin/books.php">إدارة الكتب</a></li>
            <li><a href="/pages/admin/borrows.php">إدارة الاستعارات</a></li>
            <li><a href="/pages/logout.php">تسجيل الخروج</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>📦 إدارة الكتب (مشرف)</h2>

    <?php if ($success): ?>
        <div class="msg-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="msg-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add Book Form -->
    <div class="add-form">
        <h3>➕ إضافة كتاب جديد</h3>
        <form action="/pages/admin/books.php" method="POST">
            <input type="hidden" name="action" value="add">
            <input type="text" name="title" placeholder="عنوان الكتاب" required>
            <input type="text" name="author" placeholder="اسم المؤلف" required>
            <input type="text" name="category" placeholder="التصنيف" required>
            <input type="number" name="quantity" placeholder="الكمية" min="1" value="1" required>
            <button type="submit">إضافة الكتاب</button>
        </form>
    </div>

    <!-- Books Table -->
    <h3>📋 جميع الكتب (<?= count($books) ?>)</h3>

    <?php if (empty($books)): ?>
        <p style="color:#888;">لا توجد كتب.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>المؤلف</th>
                <th>التصنيف</th>
                <th>الكمية</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td><?= $book['id'] ?></td>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['category']) ?></td>
                <td><?= $book['quantity'] ?></td>
                <td>
                    <a href="/pages/admin/edit_book.php?id=<?= $book['id'] ?>" class="btn-edit">✏️ تعديل</a>
                    <form action="/pages/admin/books.php" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكتاب؟')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <button type="submit" class="btn-delete">🗑️ حذف</button>
                    </form>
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
