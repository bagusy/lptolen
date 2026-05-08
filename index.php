<?php
require __DIR__ . '/config.php';

try {
    $stmt = db()->query('SELECT id, name, description, price, original_price, image, store_link
                         FROM products WHERE is_active = 1 ORDER BY created_at DESC');
    $products = $stmt->fetchAll();
} catch (Throwable $e) {
    $products = [];
    $dbError = $e->getMessage();
}

$siteTitle    = setting('site_title', 'Toko Produk Pilihan');
$storeDesc    = setting('store_description', '');
$heroHeadline = setting('hero_headline', 'Produk Berkualitas, Harga Terbaik');
$heroSubtitle = setting('hero_subtitle', 'Temukan produk pilihan kami.');
$footerText   = setting('footer_text', '© ' . date('Y'));
$whatsapp     = setting('whatsapp', '');

// Deskripsi toko punya prioritas untuk SEO; fallback ke subtitle hero.
$metaDesc = $storeDesc !== '' ? $storeDesc : $heroSubtitle;
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($siteTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<meta property="og:title" content="<?= e($siteTitle) ?>">
<meta property="og:description" content="<?= e($metaDesc) ?>">
<meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="<?= url('') ?>">
      <span class="logo-mark"></span>
      <span><?= e($siteTitle) ?></span>
    </a>
    <nav>
      <a href="#produk">Produk</a>
      <a href="#tentang">Tentang</a>
      <?php if ($whatsapp): ?>
        <a class="btn-outline btn-sm" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener">Hubungi Kami</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="hero-bg" aria-hidden="true">
    <span class="blob blob-1"></span>
    <span class="blob blob-2"></span>
  </div>
  <div class="container hero-inner">
    <span class="eyebrow">Selamat datang di <?= e($siteTitle) ?></span>
    <h1><?= e($heroHeadline) ?></h1>
    <p class="lead"><?= e($heroSubtitle) ?></p>
    <div class="hero-cta">
      <a href="#produk" class="btn-primary btn-lg">Lihat Produk</a>
      <?php if ($whatsapp): ?>
        <a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener" class="btn-ghost btn-lg">Tanya via WhatsApp</a>
      <?php endif; ?>
    </div>
    <ul class="trust-pills">
      <li>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
        <span>Produk Original</span>
      </li>
      <li>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <span>Garansi Resmi</span>
      </li>
      <li>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        <span>Pengiriman Cepat</span>
      </li>
    </ul>
  </div>
</section>

<section id="produk" class="products">
  <div class="container">
    <header class="section-head">
      <span class="eyebrow">Katalog</span>
      <h2>Produk Kami</h2>
      <p class="section-sub">Pilih produk favoritmu, klik tombol beli, dan langsung diarahkan ke toko resmi kami.</p>
    </header>

    <?php if (!empty($dbError)): ?>
      <div class="empty">Database belum siap. Pastikan sudah import <code>db.sql</code> dan sesuaikan <code>config.php</code>.</div>
    <?php elseif (empty($products)): ?>
      <div class="empty">Belum ada produk untuk ditampilkan saat ini.</div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($products as $i => $p): ?>
          <?php
            $hasDiscount  = !empty($p['original_price']) && (float)$p['original_price'] > (float)$p['price'];
            $discountPct  = $hasDiscount
              ? (int)round((1 - ($p['price'] / $p['original_price'])) * 100)
              : 0;
          ?>
          <article class="card" style="--i:<?= $i ?>">
            <a href="<?= e($p['store_link']) ?>" target="_blank" rel="noopener nofollow" class="card-img">
              <?php if ($hasDiscount): ?>
                <span class="discount-badge">-<?= $discountPct ?>%</span>
              <?php endif; ?>
              <?php if ($p['image']): ?>
                <img src="<?= url('assets/uploads/' . $p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
              <?php else: ?>
                <div class="placeholder">Tanpa Gambar</div>
              <?php endif; ?>
            </a>
            <div class="card-body">
              <h3><?= e($p['name']) ?></h3>
              <p class="desc"><?= nl2br(e($p['description'])) ?></p>
              <div class="price-row">
                <?php if ($hasDiscount): ?>
                  <span class="price-old"><?= rupiah($p['original_price']) ?></span>
                <?php endif; ?>
                <span class="price"><?= rupiah($p['price']) ?></span>
              </div>
              <a href="<?= e($p['store_link']) ?>"
                 target="_blank" rel="noopener nofollow"
                 class="btn-primary btn-block">
                Beli di Toko
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section id="tentang" class="cta-band">
  <div class="container cta-inner">
    <div>
      <h2>Belum menemukan yang dicari?</h2>
      <p>Hubungi kami langsung, tim kami siap bantu pilihkan produk terbaik untuk Anda.</p>
    </div>
    <?php if ($whatsapp): ?>
      <a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener" class="btn-primary btn-lg">Chat WhatsApp</a>
    <?php else: ?>
      <a href="#produk" class="btn-primary btn-lg">Lihat Semua Produk</a>
    <?php endif; ?>
  </div>
</section>

<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <div class="footer-brand-row">
        <span class="logo-mark"></span>
        <strong><?= e($siteTitle) ?></strong>
      </div>
      <?php if ($storeDesc !== ''): ?>
        <p class="footer-tagline"><?= e($storeDesc) ?></p>
      <?php endif; ?>
    </div>
    <p class="muted footer-copy"><?= e($footerText) ?></p>
  </div>
</footer>

</body>
</html>
