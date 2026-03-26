<?php
session_start();

// If already logged in, go to homepage
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'يرجى ملء جميع الحقول.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE name = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - Code Vortex</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <span class="icon">📚</span>
        <h1>Code Vortex</h1>
    </div>
</header>

<div class="container">
    <h2>تسجيل الدخول</h2>

    <?php if ($error): ?>
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <label>:اسم المستخدم</label>
        <input type="text" name="username" placeholder="أدخل اسم المستخدم" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

        <label>:كلمة المرور</label>
        <input type="password" name="password" placeholder="أدخل كلمة المرور" required>

        <button type="submit">دخول</button>
    </form>

    <p>هل ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a></p>
</div>

<footer class="footer">
    <p>Designed by <span class="name">Eng. Youssef Hany</span> © 2026</p>
</footer>

</body>
</html>
