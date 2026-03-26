<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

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
        $check = mysqli_prepare($conn, "SELECT quantity, title FROM books WHERE id = ? AND quantity > 0");
        mysqli_stmt_bind_param($check, 'i', $book_id);
        mysqli_stmt_execute($check);
        $res  = mysqli_stmt_get_result($check);
        $book = mysqli_fetch_assoc($res);
        mysqli_stmt_close($check);

        if (!$book) {
            $error = 'الكتاب المختار غير متاح حالياً أو لا يوجد.';
        } else {
            // Check if user already borrowed this book and not returned
            $dup = mysqli_prepare($conn,
                "SELECT id FROM borrow_records WHERE user_id=? AND book_id=? AND status='borrowed'");
            mysqli_stmt_bind_param($dup, 'ii', $user_id, $book_id);
            mysqli_stmt_execute($dup);
            mysqli_stmt_store_result($dup);
            $alreadyBorrowed = mysqli_stmt_num_rows($dup) > 0;
            mysqli_stmt_close($dup);

            if ($alreadyBorrowed) {
                $error = 'لقد استعرت هذا الكتاب بالفعل ولم تقم بإعادته بعد.';
            } else {
                // Insert borrow record
                $borrow_date = date('Y-m-d');
                $status      = 'borrowed';

                $insert = mysqli_prepare($conn,
                    "INSERT INTO borrow_records (user_id, book_id, borrow_date, return_date, status)
                     VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($insert, 'iisss', $user_id, $book_id, $borrow_date, $return_date, $status);

                if (mysqli_stmt_execute($insert)) {
                    // Decrease quantity
                    $update = mysqli_prepare($conn, "UPDATE books SET quantity = quantity - 1 WHERE id = ?");
                    mysqli_stmt_bind_param($update, 'i', $book_id);
                    mysqli_stmt_execute($update);
                    mysqli_stmt_close($update);
                    $success = 'تمت استعارة كتاب "' . htmlspecialchars($book['title']) . '" بنجاح! موعد الإرجاع: ' . $return_date;
                } else {
                    $error = 'حدث خطأ أثناء تسجيل الاستعارة.';
                }
                mysqli_stmt_close($insert);
            }
        }
    }
}

// Pre-select book from URL param (coming from books.php)
$preselect = isset($_GET['book_id']) ? (int) $_GET['book_id'] : 0;

// Fetch available books
$res_books   = mysqli_query($conn, "SELECT id, title, author, quantity FROM books WHERE quantity > 0 ORDER BY title ASC");
$avail_books = mysqli_fetch_all($res_books, MYSQLI_ASSOC);

// Fetch current user's borrows
$res_my = mysqli_prepare($conn,
    "SELECT br.id, b.title, br.borrow_date, br.return_date, br.status
     FROM borrow_records br
     JOIN books b ON br.book_id = b.id
     WHERE br.user_id = ?
     ORDER BY br.borrow_date DESC");
mysqli_stmt_bind_param($res_my, 'i', $_SESSION['user_id']);
mysqli_stmt_execute($res_my);
$my_borrows = mysqli_fetch_all(mysqli_stmt_get_result($res_my), MYSQLI_ASSOC);
mysqli_stmt_close($res_my);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>استعارة كتاب - Code Vortex</title>
    <link rel="stylesheet" href="../css/style.css">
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
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="books.php">الكتب</a></li>
            <li><a href="borrow.php">استعارة كتاب</a></li>
            <li><a href="logout.php">تسجيل الخروج</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>استعارة كتاب</h2>

    <?php if ($error): ?>
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">
            <?= $error ?>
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
    <form action="borrow.php" method="POST">

        <label>:اختر الكتاب</label>
        <select name="book_id" required>
            <option value="">-- اختر كتاباً --</option>
            <?php foreach ($avail_books as $b): ?>
                <option value="<?= $b['id'] ?>" <?= ($preselect === $b['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['title']) ?> — <?= htmlspecialchars($b['author']) ?>
                    (متاح: <?= $b['quantity'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>:تاريخ الإرجاع المتوقع</label>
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
    <p>Designed by <span class="name">Eng. Youssef Hany</span> © 2026</p>
</footer>

</body>
</html>
