<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';

if (admin_logged_in()) {
    redirect(ADMIN_URL . '/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = (int) $admin['id'];
        redirect(ADMIN_URL . '/dashboard.php');
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | <?= e(setting('site_name')) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Cormorant+Garamond:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css">
</head>
<body class="admin-body">
  <div class="login-wrap">
    <form class="login-card" method="post">
      <h1><?= e(setting('site_name')) ?></h1>
      <p>Admin panel login</p>
      <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
      <div class="form-grid" style="grid-template-columns:1fr;">
        <label>Email
          <input type="email" name="email" required value="<?= e($_POST['email'] ?? 'admin@shuklamarbleart.com') ?>">
        </label>
        <label>Password
          <input type="password" name="password" required>
        </label>
        <button class="btn" type="submit">Login</button>
      </div>
      <p style="margin-top:1rem;font-size:.88rem;">Default: admin@shuklamarbleart.com / admin123</p>
    </form>
  </div>
</body>
</html>
