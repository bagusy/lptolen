<?php
require_once __DIR__ . '/auth.php';
require_login();

$keys = ['site_title', 'store_description', 'hero_headline', 'hero_subtitle', 'whatsapp', 'footer_text'];

// Ambil setting saat ini
$current = [];
foreach (db()->query('SELECT key_name, value FROM site_settings') as $row) {
    $current[$row['key_name']] = $row['value'];
}
foreach ($keys as $k) {
    if (!array_key_exists($k, $current)) $current[$k] = '';
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        $errors[] = 'Token tidak valid.';
    } else {
        try {
            $stmt = db()->prepare(
                'INSERT INTO site_settings (key_name, value) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE value = VALUES(value)'
            );
            foreach ($keys as $k) {
                $val = trim((string)($_POST[$k] ?? ''));
                $stmt->execute([$k, $val]);
                $current[$k] = $val;
            }
            flash('ok', 'Pengaturan landing page disimpan.');
            header('Location: ' . url('manage/settings.php'));
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Pengaturan Landing Page';
require __DIR__ . '/_layout_top.php';
?>

<div class="page-head">
  <h1>Pengaturan Landing Page</h1>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-err"><?= e(implode(' · ', $errors)) ?></div>
<?php endif; ?>

<form class="form-card" method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

  <h2 class="form-section">Identitas Toko</h2>

  <label>
    <span>Nama Toko *</span>
    <input type="text" name="site_title" maxlength="120" required value="<?= e($current['site_title']) ?>">
    <small class="muted">Tampil di header, tab browser, dan footer.</small>
  </label>

  <label>
    <span>Deskripsi Toko</span>
    <textarea name="store_description" rows="3" maxlength="300" placeholder="Contoh: Toko fashion pria terpercaya sejak 2020 dengan 1000+ pelanggan puas."><?= e($current['store_description']) ?></textarea>
    <small class="muted">Dipakai untuk meta description SEO dan tagline di footer. Maks 300 karakter.</small>
  </label>

  <h2 class="form-section">Konten Hero</h2>

  <label>
    <span>Headline Hero</span>
    <input type="text" name="hero_headline" maxlength="180" value="<?= e($current['hero_headline']) ?>">
    <small class="muted">Judul besar di bagian atas landing page.</small>
  </label>

  <label>
    <span>Subtitle Hero</span>
    <textarea name="hero_subtitle" rows="3"><?= e($current['hero_subtitle']) ?></textarea>
    <small class="muted">Kalimat pendukung di bawah headline.</small>
  </label>

  <h2 class="form-section">Kontak & Footer</h2>

  <label>
    <span>Nomor WhatsApp</span>
    <input type="text" name="whatsapp" pattern="[0-9]*" placeholder="6281234567890" value="<?= e($current['whatsapp']) ?>">
    <small class="muted">Format internasional tanpa "+". Kosongkan untuk menyembunyikan tombol "Hubungi Kami".</small>
  </label>

  <label>
    <span>Teks Footer</span>
    <input type="text" name="footer_text" maxlength="200" value="<?= e($current['footer_text']) ?>">
  </label>

  <div class="form-actions">
    <button type="submit" class="btn-primary">Simpan Pengaturan</button>
    <a href="<?= url('manage/dashboard.php') ?>" class="btn-outline">Batal</a>
    <a href="<?= url('') ?>" target="_blank" class="btn-outline">Lihat Landing &#8599;</a>
  </div>
</form>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
