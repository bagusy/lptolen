<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'Admin';
$flashOk   = flash('ok');
$flashErr  = flash('err');
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> &middot; Admin</title>
<link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
</head>
<body>

<header class="admin-header">
  <div class="container header-inner">
    <a class="logo" href="<?= url('manage/dashboard.php') ?>">Admin Panel</a>
    <nav>
      <a href="<?= url('manage/dashboard.php') ?>">Produk</a>
      <a href="<?= url('manage/settings.php') ?>">Pengaturan</a>
      <a href="<?= url('') ?>" target="_blank">Lihat Landing &#8599;</a>
      <span class="muted">·</span>
      <span class="muted"><?= e(current_admin_username()) ?></span>
      <a href="<?= url('manage/logout.php') ?>" class="btn-outline btn-sm">Logout</a>
    </nav>
  </div>
</header>

<main class="admin-main container">
  <?php if ($flashOk): ?><div class="alert alert-ok"><?= e($flashOk) ?></div><?php endif; ?>
  <?php if ($flashErr): ?><div class="alert alert-err"><?= e($flashErr) ?></div><?php endif; ?>
