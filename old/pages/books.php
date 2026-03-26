<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../includes/db.php';

$books = $pdo->query("SELECT id, title, author, category, quantity FROM books ORDER BY title ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الكتب - Code Vortex</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        .container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            text-align: center;
        }

        #searchInput {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td { border: 1px solid #ddd; }
        th, td        { padding: 12px; text-align: center; }
        th            { background: #1e3a5f; color: white; }

        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover           { background-color: #eaf3ff; }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge.available { background: #d4edda; color: #155724; }
        .badge.borrowed  { background: #f8d7da; color: #721c24; }

        .borrow-link {
            display: inline-block;
            padding: 5px 14px;
            background: #3498db;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }
        .borrow-link:hover { background: #2980b9; text-decoration: none; }
        .borrow-link.disabled {
            background: #ccc;
            pointer-events: none;
        }

        .books-count {
            text-align: right;
            color: #666;
            font-size: 13px;
            margin-bottom: 8px;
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
    <h2>الكتب المتاحة في المكتبة</h2>

    <div class="books-count">إجمالي الكتب: <?= count($books) ?></div>

    <input type="text" id="searchInput" placeholder="ابحث باسم الكتاب أو المؤلف أو التصنيف...">

    <?php if (empty($books)): ?>
        <p style="color:#888;">لا توجد كتب مضافة بعد.</p>
    <?php else: ?>
    <table id="booksTable">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الكتاب</th>
                <th>المؤلف</th>
                <th>التصنيف</th>
                <th>الحالة</th>
                <th>استعارة</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td><?= $book['id'] ?></td>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['category']) ?></td>
                <td>
                    <?php if ($book['quantity'] > 0): ?>
                        <span class="badge available">متاح (<?= $book['quantity'] ?>)</span>
                    <?php else: ?>
                        <span class="badge borrowed">مستعار</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($book['quantity'] > 0): ?>
                        <a href="/pages/borrow.php?book_id=<?= $book['id'] ?>" class="borrow-link">استعر</a>
                    <?php else: ?>
                        <a href="#" class="borrow-link disabled">غير متاح</a>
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

<script>
    const searchInput = document.getElementById("searchInput");
    const tbody = document.querySelector("#booksTable tbody");

    searchInput.addEventListener("keyup", function () {
        const filter = searchInput.value.toLowerCase();
        const rows = tbody ? tbody.getElementsByTagName("tr") : [];

        for (let row of rows) {
            const cells = row.getElementsByTagName("td");
            let match = false;
            for (let i = 1; i <= 3; i++) {
                if (cells[i] && cells[i].textContent.toLowerCase().includes(filter)) {
                    match = true;
                    break;
                }
            }
            row.style.display = match ? "" : "none";
        }
    });
</script>

</body>
</html>
