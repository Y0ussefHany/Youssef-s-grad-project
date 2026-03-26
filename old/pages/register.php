<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: /pages/home.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'يرجى ملء جميع الحقول.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صحيح.';
    } elseif (strlen($password) < 6) {
        $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE name = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $error = 'اسم المستخدم أو البريد الإلكتروني مستخدم بالفعل.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");

            if ($ins->execute([$username, $email, $hashed])) {
                $success = 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.';
            } else {
                $error = 'حدث خطأ أثناء إنشاء الحساب.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب - Code Vortex</title>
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
    <h2>إنشاء حساب جديد</h2>

    <?php if ($error): ?>
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">
            <?= htmlspecialchars($success) ?>
            <br><a href="/pages/login.php">تسجيل الدخول الآن</a>
        </div>
    <?php endif; ?>

    <form action="/pages/register.php" method="POST">
        <label>اسم المستخدم:</label>
        <input type="text" name="username" placeholder="أدخل اسم المستخدم" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" placeholder="أدخل البريد الإلكتروني" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

        <label>كلمة المرور:</label>
        <input type="password" name="password" placeholder="أدخل كلمة المرور (6 أحرف على الأقل)" required>

        <button type="submit">إنشاء الحساب</button>
    </form>

    <p>هل لديك حساب؟ <a href="/pages/login.php">تسجيل الدخول</a></p>
</div>

<footer class="footer">
    <p>Designed by <span class="name">Eng. Youssef Hany</span> &copy; 2026</p>
</footer>

</body>
</html>
