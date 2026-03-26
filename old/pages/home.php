<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../includes/db.php';

// Fetch latest 4 available books
$books = $pdo->query("SELECT id, title, author, quantity FROM books ORDER BY id DESC LIMIT 4")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الرئيسية - Code Vortex</title>
<link rel="stylesheet" href="/public/css/style.css">
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: linear-gradient(to right, #74ebd5, #ACB6E5);
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 60px auto;
    text-align: center;
    color: #1e3a5f;
}

.welcome-box {
    background: white;
    border-radius: 12px;
    padding: 25px 30px;
    margin-bottom: 35px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.welcome-box h2 { margin: 0 0 8px; color: #1e3a5f; }
.welcome-box p  { margin: 0; color: #555; }

.books-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
    margin-top: 20px;
}

.book-card {
    width: 220px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 18px rgba(0,0,0,0.18);
    transition: transform 0.3s, box-shadow 0.3s;
    background: white;
    color: #1e3a5f;
    padding-bottom: 15px;
}

.book-card .book-cover {
    width: 100%;
    height: 220px;
    background: linear-gradient(135deg, #1e3a5f, #74ebd5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
}

.book-card h3 { margin: 10px 10px 4px; font-size: 15px; }
.book-card p  { margin: 0 10px; font-size: 12px; color: #666; }

.badge {
    display: inline-block;
    margin: 6px 10px 0;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}
.badge.available { background: #d4edda; color: #155724; }
.badge.borrowed  { background: #f8d7da; color: #721c24; }

.book-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
}

.section-title {
    font-size: 20px;
    font-weight: bold;
    color: #1e3a5f;
    margin-bottom: 20px;
    background: white;
    display: inline-block;
    padding: 8px 20px;
    border-radius: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.no-books {
    background: white;
    border-radius: 10px;
    padding: 30px;
    color: #888;
    font-size: 16px;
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
    <div class="welcome-box">
        <h2>مرحبًا، <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h2>
        <p>مرحبًا بك في مكتبة Code Vortex — استعرض الكتب أو استعر ما يعجبك</p>
    </div>

    <div class="section-title">📖 أحدث الكتب المتاحة</div>

    <?php if (empty($books)): ?>
        <div class="no-books">لا توجد كتب في المكتبة بعد.</div>
    <?php else: ?>
    <div class="books-grid">
        <?php foreach ($books as $book): ?>
        <div class="book-card">
            <div class="book-cover">📚</div>
            <h3><?= htmlspecialchars($book['title']) ?></h3>
            <p><?= htmlspecialchars($book['author']) ?></p>
            <?php if ($book['quantity'] > 0): ?>
                <span class="badge available">متاح (<?= $book['quantity'] ?>)</span>
            <?php else: ?>
                <span class="badge borrowed">غير متاح</span>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <p>Designed by <span class="name">Eng. Youssef Hany</span> &copy; 2026</p>
</footer>

</body>
</html>
