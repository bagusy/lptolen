<?php
/**
 * Installer satu kali.
 * Jalankan dengan membuka http://localhost/landingpageproduk/install.php di browser
 * SETELAH meng-import db.sql. Akan membuat akun admin default.
 *
 * HAPUS file ini setelah selesai untuk keamanan.
 */
require __DIR__ . '/config.php';

$messages = [];
$errors   = [];

try {
    $pdo = db();

    // Pastikan tabel ada (re-run db.sql agar idempotent jika user lupa)
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        username VARCHAR(64) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Buat folder upload
    if (!is_dir(UPLOAD_DIR)) {
        if (mkdir(UPLOAD_DIR, 0775, true)) {
            $messages[] = 'Folder upload dibuat: ' . UPLOAD_DIR;
        } else {
            $errors[] = 'Gagal membuat folder upload: ' . UPLOAD_DIR;
        }
    } else {
        $messages[] = 'Folder upload sudah ada.';
    }

    // Seed admin default jika belum ada
    $count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($count === 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $stmt->execute(['admin', $hash]);
        $messages[] = 'Akun admin default dibuat — username: <b>admin</b>, password: <b>admin123</b>. Segera ubah password setelah login.';
    } else {
        $messages[] = 'Sudah ada akun admin (' . $count . '). Lewati seeding.';
    }

    $messages[] = 'Instalasi selesai. <b>Hapus file install.php sekarang.</b>';
} catch (Throwable $e) {
    $errors[] = 'Error: ' . $e->getMessage();
}
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Installer</title>
<style>
body{font-family:system-ui,sans-serif;max-width:640px;margin:60px auto;padding:0 20px;color:#222}
h1{margin-bottom:8px}
.box{padding:14px 18px;border-radius:8px;margin:10px 0}
.ok{background:#e7f7ec;border:1px solid #b6e2c4}
.err{background:#fdecea;border:1px solid #f5b7b1}
a.btn{display:inline-block;margin-top:16px;padding:10px 16px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px}
</style>
</head>
<body>
<h1>Installer Landing Page Produk</h1>
<?php foreach ($messages as $m): ?>
  <div class="box ok"><?= $m ?></div>
<?php endforeach; ?>
<?php foreach ($errors as $err): ?>
  <div class="box err"><?= e($err) ?></div>
<?php endforeach; ?>

<a class="btn" href="<?= url('manage/login.php') ?>">Login Admin</a>
<a class="btn" href="<?= url('') ?>" style="background:#16a34a">Lihat Landing Page</a>
</body>
</html>
