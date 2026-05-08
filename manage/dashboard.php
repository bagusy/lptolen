<?php
$pageTitle = 'Daftar Produk';
require __DIR__ . '/_layout_top.php';

$stmt = db()->query('SELECT id, name, price, image, store_link, is_active, updated_at
                     FROM products ORDER BY created_at DESC');
$products = $stmt->fetchAll();
?>

<div class="page-head">
  <h1>Daftar Produk</h1>
  <a href="<?= url('manage/product-form.php') ?>" class="btn-primary">+ Tambah Produk</a>
</div>

<?php if (empty($products)): ?>
  <div class="card-empty">Belum ada produk. Klik <b>Tambah Produk</b> untuk memulai.</div>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th style="width:80px">Gambar</th>
          <th>Nama</th>
          <th style="width:140px">Harga</th>
          <th style="width:90px">Status</th>
          <th style="width:160px">Link Toko</th>
          <th style="width:170px">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td>
            <?php if ($p['image']): ?>
              <img class="thumb" src="<?= url('assets/uploads/' . $p['image']) ?>" alt="">
            <?php else: ?>
              <div class="thumb thumb-empty">—</div>
            <?php endif; ?>
          </td>
          <td><b><?= e($p['name']) ?></b></td>
          <td><?= rupiah($p['price']) ?></td>
          <td>
            <?php if ($p['is_active']): ?>
              <span class="badge badge-ok">Aktif</span>
            <?php else: ?>
              <span class="badge badge-off">Nonaktif</span>
            <?php endif; ?>
          </td>
          <td><a href="<?= e($p['store_link']) ?>" target="_blank" rel="noopener">Buka &#8599;</a></td>
          <td class="actions">
            <a href="<?= url('manage/product-form.php?id=' . (int)$p['id']) ?>" class="btn-outline btn-sm">Edit</a>
            <form method="post" action="<?= url('manage/product-delete.php') ?>"
                  onsubmit="return confirm('Hapus produk ini?');" style="display:inline">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button class="btn-danger btn-sm" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
