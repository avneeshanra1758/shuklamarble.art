<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$pageTitle = 'Dashboard';
$adminPage = 'dashboard';

$stats = [
    'products' => (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'categories' => (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'enquiries' => (int) db()->query('SELECT COUNT(*) FROM enquiries')->fetchColumn(),
    'featured' => (int) db()->query('SELECT COUNT(*) FROM products WHERE is_featured = 1')->fetchColumn(),
];

$latestEnquiries = db()->query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 8')->fetchAll();
$hasGsc = trim((string) setting('google_site_verification', '')) !== '';
$hasGa = trim((string) setting('google_analytics_id', '')) !== '';
$publicUrl = public_base_url();

require __DIR__ . '/includes/header.php';
?>

<div class="stats">
  <div class="stat-card"><span>Products</span><strong><?= $stats['products'] ?></strong></div>
  <div class="stat-card"><span>Categories</span><strong><?= $stats['categories'] ?></strong></div>
  <div class="stat-card"><span>Enquiries</span><strong><?= $stats['enquiries'] ?></strong></div>
  <div class="stat-card"><span>Featured</span><strong><?= $stats['featured'] ?></strong></div>
</div>

<div class="checklist-grid">
  <div class="checklist-card">
    <h3>Manage Website (no code)</h3>
    <ul>
      <li><a href="<?= ADMIN_URL ?>/products.php">Products</a> — add / edit / SEO meta</li>
      <li><a href="<?= ADMIN_URL ?>/categories.php">Categories</a> — collections + SEO</li>
      <li><a href="<?= ADMIN_URL ?>/settings.php?tab=general">Contact &amp; About</a></li>
      <li><a href="<?= ADMIN_URL ?>/settings.php?tab=homepage">Homepage text &amp; keywords</a></li>
      <li><a href="<?= ADMIN_URL ?>/settings.php?tab=seo">SEO titles &amp; descriptions</a></li>
      <li><a href="<?= ADMIN_URL ?>/enquiries.php">Enquiries</a></li>
    </ul>
  </div>
  <div class="checklist-card">
    <h3>Google Go-Live Checklist</h3>
    <ul>
      <li>Public URL: <strong><?= e($publicUrl) ?></strong> — <a href="<?= ADMIN_URL ?>/settings.php?tab=google">edit</a></li>
      <li>Search Console verify: <?= $hasGsc ? '✅ set' : '⚠️ add code' ?> — <a href="<?= ADMIN_URL ?>/settings.php?tab=google">Google / Live</a></li>
      <li>Analytics GA4: <?= $hasGa ? '✅ set' : 'optional' ?></li>
      <li>Submit sitemap: <a href="<?= e($publicUrl) ?>/sitemap.xml" target="_blank"><?= e($publicUrl) ?>/sitemap.xml</a></li>
      <li>Preview robots: <a href="<?= BASE_URL ?>/robots.txt" target="_blank">robots.txt</a></li>
      <li>HTML map: <a href="<?= e(url_sitemap_html()) ?>" target="_blank">site-map</a></li>
    </ul>
  </div>
</div>

<div class="panel">
  <div class="toolbar">
    <h3 style="margin:0;">Latest Enquiries</h3>
    <a class="btn btn-sm" href="<?= ADMIN_URL ?>/enquiries.php">View all</a>
  </div>
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Product</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$latestEnquiries): ?>
        <tr><td colspan="4">No enquiries yet.</td></tr>
      <?php else: ?>
        <?php foreach ($latestEnquiries as $row): ?>
          <tr>
            <td><?= e($row['name']) ?></td>
            <td><?= e($row['phone']) ?></td>
            <td><?= e($row['product_name'] ?: 'General') ?></td>
            <td><?= e(date('d M Y, h:i A', strtotime($row['created_at']))) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
