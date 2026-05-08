<?php
require_once __DIR__ . '/auth.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;

$product = [
    'id' => 0, 'name' => '', 'description' => '', 'price' => '', 'original_price' => '',
    'image' => null, 'store_link' => '', 'is_active' => 1,
];

if ($isEdit) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('err', 'Produk tidak ditemukan.');
        header('Location: ' . url('manage/dashboard.php'));
        exit;
    }
    $product = $found;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        $errors[] = 'Token tidak valid.';
    }

    $name          = trim($_POST['name'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $price         = $_POST['price'] ?? '';
    $originalPrice = trim((string)($_POST['original_price'] ?? ''));
    $storeLink     = trim($_POST['store_link'] ?? '');
    $isActive      = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '')                      $errors[] = 'Nama produk wajib diisi.';
    if ($description === '')               $errors[] = 'Deskripsi wajib diisi.';
    if (!is_numeric($price) || $price < 0) $errors[] = 'Harga harus angka >= 0.';
    if ($originalPrice !== '') {
        if (!is_numeric($originalPrice) || $originalPrice < 0) {
            $errors[] = 'Harga coret harus angka >= 0.';
        } elseif ((float)$originalPrice <= (float)$price) {
            $errors[] = 'Harga coret harus lebih besar dari harga jual.';
        }
    }
    if ($storeLink === '' || !filter_var($storeLink, FILTER_VALIDATE_URL)) {
        $errors[] = 'Link toko wajib diisi dan harus URL valid (mis. https://...).';
    }

    // ---- Upload gambar (opsional) ----
    $imageName = $product['image'];
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal (kode: ' . $_FILES['image']['error'] . ').';
        } else {
            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($_FILES['image']['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Format gambar harus JPG, PNG, WEBP, atau GIF.';
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $errors[] = 'Ukuran gambar maksimal 5MB.';
            } else {
                if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0775, true);
                $ext      = $allowed[$mime];
                $newName  = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $destPath = UPLOAD_DIR . '/' . $newName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $destPath)) {
                    // Hapus gambar lama jika ada (saat edit)
                    if (!empty($product['image'])) {
                        $old = UPLOAD_DIR . '/' . $product['image'];
                        if (is_file($old)) @unlink($old);
                    }
                    $imageName = $newName;
                } else {
                    $errors[] = 'Gagal memindahkan file upload. Periksa permission folder ' . UPLOAD_DIR;
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            $originalPriceDb = ($originalPrice === '') ? null : $originalPrice;
            if ($isEdit) {
                $stmt = db()->prepare('UPDATE products
                    SET name=?, description=?, price=?, original_price=?, image=?, store_link=?, is_active=?
                    WHERE id=?');
                $stmt->execute([$name, $description, $price, $originalPriceDb, $imageName, $storeLink, $isActive, $id]);
                flash('ok', 'Produk berhasil diperbarui.');
            } else {
                $stmt = db()->prepare('INSERT INTO products
                    (name, description, price, original_price, image, store_link, is_active)
                    VALUES (?,?,?,?,?,?,?)');
                $stmt->execute([$name, $description, $price, $originalPriceDb, $imageName, $storeLink, $isActive]);
                flash('ok', 'Produk berhasil ditambahkan.');
            }
            header('Location: ' . url('manage/dashboard.php'));
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }

    // Pertahankan input setelah error
    $product = array_merge($product, [
        'name' => $name, 'description' => $description, 'price' => $price,
        'original_price' => $originalPrice,
        'store_link' => $storeLink, 'is_active' => $isActive, 'image' => $imageName,
    ]);
}

$pageTitle = $isEdit ? 'Edit Produk' : 'Tambah Produk';
require __DIR__ . '/_layout_top.php';
?>

<div class="page-head">
  <h1><?= e($pageTitle) ?></h1>
  <a href="<?= url('manage/dashboard.php') ?>" class="btn-outline">&larr; Kembali</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-err">
    <ul style="margin:0;padding-left:18px">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form class="form-card" method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

  <label>
    <span>Nama Produk *</span>
    <input type="text" name="name" required maxlength="150" value="<?= e($product['name']) ?>">
  </label>

  <label>
    <span>Deskripsi / Profil Produk *</span>
    <textarea name="description" rows="5" required><?= e($product['description']) ?></textarea>
  </label>

  <div class="row">
    <label class="col">
      <span>Harga Jual (Rp) *</span>
      <input type="number" name="price" min="0" step="any" required value="<?= e((string)$product['price']) ?>">
    </label>

    <label class="col">
      <span>Harga Coret (Rp) <small class="muted">— opsional, untuk diskon</small></span>
      <input type="number" name="original_price" min="0" step="any" placeholder="Kosongkan jika tidak ada diskon" value="<?= e((string)($product['original_price'] ?? '')) ?>">
    </label>
  </div>

  <label>
    <span>Link Toko Online *</span>
    <input type="url" name="store_link" required placeholder="https://shopee.co.id/..." value="<?= e($product['store_link']) ?>">
  </label>

  <label>
    <span>Gambar Produk <?= $isEdit ? '(kosongkan jika tidak diubah)' : '' ?></span>
    <input type="file" name="image" accept="image/png,image/jpeg,image/webp,image/gif">
    <?php if (!empty($product['image'])): ?>
      <div class="preview">
        <img src="<?= url('assets/uploads/' . $product['image']) ?>" alt="">
        <small>File saat ini: <?= e($product['image']) ?></small>
      </div>
    <?php endif; ?>
  </label>

  <label class="checkbox">
    <input type="checkbox" name="is_active" value="1" <?= !empty($product['is_active']) ? 'checked' : '' ?>>
    <span>Tampilkan di landing page (aktif)</span>
  </label>

  <div class="form-actions">
    <button type="submit" class="btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
    <a href="<?= url('manage/dashboard.php') ?>" class="btn-outline">Batal</a>
  </div>
</form>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
