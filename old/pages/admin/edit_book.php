<?php
session_start();
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../../includes/db.php';

$error   = '';
$success = '';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Fetch book
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: /pages/admin/books.php");
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']);
    $author   = trim($_POST['author']);
    $category = trim($_POST['category']);
    $quantity = (int) $_POST['quantity'];

    if (empty($title) || empty($author) || empty($category) || $quantity < 0) {
        $error = 'يرجى ملء جميع الحقول بشكل صحيح.';
    } else {
        $upd = $pdo->prepare("UPDATE books SET title=?, author=?, category=?, quantity=? WHERE id=?");
        $upd->execute([$title, $author, $category, $quantity, $id]);
        $success = 'تم تحديث بيانات الكتاب بنجاح!';

        // Refresh book data
        $stmt->execute([$id]);
        $book = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل كتاب - Code Vortex</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        .container { width:90%; max-width:600px; margin:40px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); }
        .msg-success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-bottom:15px; text-align:right; }
        .msg-error   { background:#f8d7da; color:#721c24; padding:10px; border-radius:6px; margin-bottom:15px; text-align:right; }
        .back-link { display:inline-block; margin-bottom:15px; color:#3498db; text-decoration:none; font-weight:bold; }
        .back-link:hover { text-decoration:underline; }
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
            <li><a href="/pages/admin/books.php">إدارة الكتب</a></li>
            <li><a href="/pages/admin/borrows.php">إدارة الاستعارات</a></li>
            <li><a href="/pages/logout.php">تسجيل الخروج</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <a href="/pages/admin/books.php" class="back-link">→ العودة لإدارة الكتب</a>
    <h2>✏️ تعديل كتاب</h2>

    <?php if ($success): ?>
        <div class="msg-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="msg-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="/pages/admin/edit_book.php?id=<?= $id ?>" method="POST">
        <label>عنوان الكتاب:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>

        <label>اسم المؤلف:</label>
        <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>

        <label>التصنيف:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($book['category']) ?>" required>

        <label>الكمية:</label>
        <input type="number" name="quantity" value="<?= $book['quantity'] ?>" min="0" required>

        <button type="submit">حفظ التعديلات</button>
    </form>
</div>

<footer class="footer">
    <p>Designed by <span class="name">Eng. Youssef Hany</span> &copy; 2026</p>
</footer>

</body>
</html>
