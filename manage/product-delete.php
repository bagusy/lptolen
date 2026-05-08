<?php
require_once __DIR__ . '/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check($_POST['csrf'] ?? null)) {
    flash('err', 'Permintaan tidak valid.');
    header('Location: ' . url('manage/dashboard.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    try {
        // Ambil nama file gambar agar bisa dihapus dari disk
        $stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        $del = db()->prepare('DELETE FROM products WHERE id = ?');
        $del->execute([$id]);

        if ($row && !empty($row['image'])) {
            $path = UPLOAD_DIR . '/' . $row['image'];
            if (is_file($path)) @unlink($path);
        }

        flash('ok', 'Produk berhasil dihapus.');
    } catch (Throwable $e) {
        flash('err', 'Gagal menghapus: ' . $e->getMessage());
    }
}

header('Location: ' . url('manage/dashboard.php'));
exit;
