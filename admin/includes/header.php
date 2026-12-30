<?php
$admin = current_admin();
$adminPage = $adminPage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin') ?> | <?= e(setting('site_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css">
</head>
<body class="admin-body">
  <aside class="admin-sidebar">
    <div class="admin-brand">
      <strong><?= e(setting('site_name')) ?></strong>
      <span>Admin Panel</span>
    </div>
    <nav>
      <a class="<?= $adminPage === 'dashboard' ? 'is-active' : '' ?>" href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a>
      <a class="<?= $adminPage === 'products' ? 'is-active' : '' ?>" href="<?= ADMIN_URL ?>/products.php">Products</a>
      <a class="<?= $adminPage === 'categories' ? 'is-active' : '' ?>" href="<?= ADMIN_URL ?>/categories.php">Categories</a>
      <a class="<?= $adminPage === 'enquiries' ? 'is-active' : '' ?>" href="<?= ADMIN_URL ?>/enquiries.php">Enquiries</a>
      <a class="<?= $adminPage === 'settings' ? 'is-active' : '' ?>" href="<?= ADMIN_URL ?>/settings.php">SEO &amp; Settings</a>
      <a href="<?= BASE_URL ?>/" target="_blank">View Website</a>
      <a href="<?= ADMIN_URL ?>/logout.php">Logout</a>
    </nav>
  </aside>
  <div class="admin-main">
    <header class="admin-top">
      <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
      <div class="admin-user"><?= e($admin['name'] ?? 'Admin') ?></div>
    </header>
    <div class="admin-content">
      <?php if ($flash = get_flash()): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>
