<?php
/**
 * index.php
 * Admin login page. If already logged in, redirect straight to dashboard.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    redirect('dashboard.php');
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Nusantara Kretek Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="login-wrap">
    <div class="clay-card login-card">
      <h1>Admin Panel</h1>
      <p>Masuk untuk mengelola konten website</p>

      <?php if ($error): ?>
        <div class="flash flash-error"><?php e($error); ?></div>
      <?php endif; ?>

      <form action="auth/login.php" method="POST">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" class="form-control" required autofocus>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="clay-btn clay-btn-primary" style="width:100%; justify-content:center;">
          Login
        </button>
      </form>
    </div>
  </div>
</body>
</html>
