<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Sitemap | All Marble Murti Pages | ' . setting('site_name');
$metaDescription = 'Explore the complete directory of Shukla Marble Art — all marble statue collections, deities, and handcrafted murtis crafted in Alwar, Rajasthan.';
$metaKeywords = 'Shukla Marble Art sitemap, marble murti directory, buy marble statue online Alwar';
$canonicalUrl = url_sitemap_html();
enforce_pretty_url($canonicalUrl);

$categories = db()->query(
    "SELECT c.*,
      (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.status = 1) AS product_count
     FROM categories c
     WHERE c.status = 1
     ORDER BY c.parent_id IS NOT NULL, c.sort_order, c.name"
)->fetchAll();

$products = db()->query(
    "SELECT p.id, p.name, p.slug, c.name AS category_name, c.slug AS category_slug
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1
     ORDER BY c.name ASC, p.name ASC"
)->fetchAll();

$byCategory = [];
foreach ($products as $p) {
    $key = $p['category_slug'] ?: 'other';
    $byCategory[$key][] = $p;
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span> <span>Sitemap</span>
    </nav>
    <h1>Site Directory — All Marble Murtis</h1>
    <p>Quickly jump to any page, deity collection, or handcrafted statue at <?= e(setting('site_name')) ?>.</p>
  </div>
</section>

<section class="section section--catalog">
  <div class="container">
    <div class="sitemap-grid" style="margin-bottom:2rem;">
      <div class="sitemap-card">
        <h3>Main Pages</h3>
        <ul>
          <li><a href="<?= e(url_home()) ?>">Home — Makrana Marble Statues</a></li>
          <li><a href="<?= e(url_products()) ?>">All Marble Statues (<?= count($products) ?>)</a></li>
          <li><a href="<?= e(url_about()) ?>">About Our Workshop</a></li>
          <li><a href="<?= e(url_contact()) ?>">Contact &amp; Enquiry</a></li>
          <li><a href="<?= e(url_search()) ?>">Search Marble Murtis</a></li>
          <li><a href="<?= e(url_sitemap_xml()) ?>">XML Sitemap</a></li>
        </ul>
      </div>

      <div class="sitemap-card sitemap-card--wide">
        <h3>All Collections &amp; Deities</h3>
        <div class="keyword-cloud__list keyword-cloud__list--compact">
          <?php foreach ($categories as $cat): ?>
            <a href="<?= e(url_category($cat['slug'])) ?>">
              <?= e($cat['name']) ?> (<?= (int) $cat['product_count'] ?>)
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="section-head">
      <div>
        <p class="section-kicker">Complete Product Index</p>
        <h2>All <?= count($products) ?> Marble Statues</h2>
      </div>
    </div>

    <div class="sitemap-grid">
      <?php foreach ($byCategory as $catSlug => $items): ?>
        <div class="sitemap-card">
          <h3>
            <?php if ($catSlug !== 'other'): ?>
              <a href="<?= e(url_category($catSlug)) ?>"><?= e($items[0]['category_name'] ?? 'Marble') ?></a>
            <?php else: ?>
              Other Marble Statues
            <?php endif; ?>
          </h3>
          <ul>
            <?php foreach ($items as $item): ?>
              <li><a href="<?= e(url_product($item['slug'])) ?>"><?= e($item['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
