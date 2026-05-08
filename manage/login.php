<?php
require __DIR__ . '/../config.php';

// Sudah login? langsung ke dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . url('manage/dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        $error = 'Token tidak valid, silakan ulangi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            try {
                $stmt = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
                $stmt->execute([$username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id']       = (int)$admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: ' . url('manage/dashboard.php'));
                    exit;
                }
                $error = 'Username atau password salah.';
            } catch (Throwable $e) {
                $error = 'Database error. Pastikan db.sql sudah di-import dan config.php benar.';
            }
        }
    }
}
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin</title>
<link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
</head>
<body class="login-page">

<form class="login-card" method="post" autocomplete="off">
  <h1>Login Admin</h1>
  <p class="muted">Kelola produk landing page</p>

  <?php if ($error): ?>
    <div class="alert alert-err"><?= e($error) ?></div>
  <?php endif; ?>

  <label>
    <span>Username</span>
    <input type="text" name="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
  </label>

  <label>
    <span>Password</span>
    <input type="password" name="password" required>
  </label>

  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <button type="submit" class="btn-primary">Masuk</button>

  <p class="muted small">
    <a href="<?= url('') ?>">&larr; Kembali ke landing page</a>
  </p>
</form>

</body>
</html>
