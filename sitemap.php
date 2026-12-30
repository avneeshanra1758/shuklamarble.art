<?php
require_once __DIR__ . '/includes/init.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [];
$urls[] = ['loc' => BASE_URL . '/', 'priority' => '1.0', 'changefreq' => 'daily'];
$urls[] = ['loc' => url_products(), 'priority' => '0.9', 'changefreq' => 'daily'];
$urls[] = ['loc' => url_about(), 'priority' => '0.6', 'changefreq' => 'monthly'];
$urls[] = ['loc' => url_contact(), 'priority' => '0.7', 'changefreq' => 'monthly'];

$urls[] = ['loc' => url_sitemap_html(), 'priority' => '0.5', 'changefreq' => 'weekly'];

foreach (db()->query('SELECT slug FROM categories WHERE status = 1')->fetchAll() as $row) {
    $urls[] = [
        'loc' => url_category($row['slug']),
        'priority' => '0.8',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d'),
    ];
}

foreach (db()->query('SELECT slug, updated_at FROM products WHERE status = 1')->fetchAll() as $row) {
    $urls[] = [
        'loc' => url_product($row['slug']),
        'priority' => '0.7',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d', strtotime($row['updated_at'] ?? 'now')),
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_XML1) ?></loc>
    <?php if (!empty($u['lastmod'])): ?><lastmod><?= e($u['lastmod']) ?></lastmod><?php endif; ?>
    <changefreq><?= e($u['changefreq']) ?></changefreq>
    <priority><?= e($u['priority']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
