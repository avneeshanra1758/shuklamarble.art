<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = setting('seo_products_title', 'Buy Marble Statue Online | All Marble Murti Collection | ' . setting('site_name'));
$metaDescription = setting('seo_products_description', 'Browse handcrafted Makrana marble statues & murtis from Shukla Marble Art, Alwar.');
$metaKeywords = setting('seo_default_keywords');
$canonicalUrl = url_products();
enforce_pretty_url($canonicalUrl);

$sort = $_GET['sort'] ?? 'latest';
$orderSql = match ($sort) {
    'price_asc' => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name' => 'p.name ASC',
    default => 'p.is_featured DESC, p.id DESC',
};

$products = db()->query(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1
     ORDER BY $orderSql"
)->fetchAll();

$categoryTree = get_category_tree();
$isAllProducts = true;
$activeCategoryId = null;
$extraSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $pageTitle,
        'description' => $metaDescription,
        'url' => $canonicalUrl,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url_home()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'All Marble Statues', 'item' => $canonicalUrl],
        ],
    ],
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span> <span>All Marble Statues</span>
    </nav>
    <h1>Buy Marble Statues &amp; Murtis Online</h1>
    <p><?= count($products) ?> handcrafted Makrana marble designs direct from Ramgarh, Alwar. Compare and order on WhatsApp or call.</p>
  </div>
</section>

<section class="section section--catalog">
  <div class="container layout-split">
    <?php require __DIR__ . '/includes/catalog-nav.php'; ?>

    <div class="catalog-main">
      <form class="filter-bar" method="get" action="<?= e(url_products()) ?>">
        <strong class="filter-bar__count"><?= count($products) ?> statues available</strong>
        <label class="filter-bar__sort">
          <span>Sort by</span>
          <select name="sort" onchange="this.form.submit()">
            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Featured &amp; Latest</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name (A–Z)</option>
          </select>
        </label>
      </form>

      <?php if (!$products): ?>
        <div class="empty-state">No products found. Message us on WhatsApp for custom statue requirements.</div>
      <?php else: ?>
        <div class="product-grid">
          <?php foreach ($products as $product): ?>
            <?php require __DIR__ . '/includes/product-card.php'; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section--compact section--tint">
  <div class="container seo-content">
    <article class="seo-content__main">
      <h2>Marble Murti Collection from Alwar, Rajasthan</h2>
      <p>
        Looking to <strong>buy marble statue online</strong> directly from artisans? Shukla Marble Art manufactures authentic Makrana white and black marble murtis in Ramgarh, Alwar —
        including Ganesh Ji, Hanuman Ji, Durga Mata, Ram Darbar, Shiv Parvati, Kaal Bhairav, Khatu Shyam, Krishna, Lakshmi, Saraswati, spiritual gurus, and personalised statues.
        Browse designs above and tap WhatsApp for factory pricing, size options, and pan-India delivery guidance.
      </p>
      <h3>Popular marble murti searches</h3>
      <div class="keyword-cloud__list keyword-cloud__list--compact">
        <?php
        $productPageKeywords = [
            'Ganesh marble statue',
            'Hanuman Ji marble murti',
            'Durga Mata marble idol',
            'Ram Darbar marble murti',
            'Shiv Parvati statue',
            'Kaal Bhairav marble murti',
            'Khatu Shyam marble bust',
            'custom marble statue Alwar',
        ];
        foreach ($productPageKeywords as $kw):
        ?>
          <a href="<?= e(url_search($kw)) ?>"><?= e($kw) ?></a>
        <?php endforeach; ?>
      </div>
    </article>
    <aside class="seo-content__side">
      <h3>Why order directly from us?</h3>
      <ul class="seo-bullets">
        <li>Direct manufacturer pricing — no middlemen</li>
        <li>Authentic Makrana &amp; white marble carving</li>
        <li>Home mandir &amp; large temple sizes</li>
        <li>Custom &amp; personalised marble portraits</li>
        <li>Instant quote on call &amp; WhatsApp</li>
      </ul>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! Please share the marble murti price list and sizes.')) ?>" target="_blank" rel="noopener" style="width:100%;margin-top:1rem;">Ask Price List on WhatsApp</a>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
