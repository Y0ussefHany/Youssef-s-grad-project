<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: /pages/home.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'يرجى ملء جميع الحقول.';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE name = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: /pages/home.php");
            exit();
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - Code Vortex</title>
    <link rel="stylesheet" href="/public/css/style.css">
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

    <form action="/pages/login.php" method="POST">
        <label>اسم المستخدم:</label>
        <input type="text" name="username" placeholder="أدخل اسم المستخدم" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

        <label>كلمة المرور:</label>
        <input type="password" name="password" placeholder="أدخل كلمة المرور" required>

        <button type="submit">دخول</button>
    </form>

    <p>هل ليس لديك حساب؟ <a href="/pages/register.php">إنشاء حساب</a></p>
</div>

<footer class="footer">
    <p>Designed by <span class="name">Eng. Youssef Hany</span> &copy; 2026</p>
</footer>

</body>
</html>
