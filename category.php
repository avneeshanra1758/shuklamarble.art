<?php
require_once __DIR__ . '/includes/init.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    redirect(url_products());
}

$stmt = db()->prepare('SELECT * FROM categories WHERE slug = ? AND status = 1 LIMIT 1');
$stmt->execute([$slug]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404);
    $pageTitle = 'Category Not Found | ' . setting('site_name');
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container empty-state">Category not found. <a href="' . e(url_products()) . '">Browse all statues →</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$ids = [(int) $category['id']];
$childStmt = db()->prepare('SELECT id FROM categories WHERE parent_id = ? AND status = 1');
$childStmt->execute([(int) $category['id']]);
$children = $childStmt->fetchAll();
foreach ($children as $child) {
    $ids[] = (int) $child['id'];
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));
$productsStmt = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1 AND p.category_id IN ($placeholders)
     ORDER BY p.is_featured DESC, p.id DESC"
);
$productsStmt->execute($ids);
$products = $productsStmt->fetchAll();

$seo = build_category_seo($category, count($products));
$pageTitle = $seo['title'];
$metaDescription = $seo['description'];
$metaKeywords = $seo['keywords'];
$canonicalUrl = url_category($category['slug']);
enforce_pretty_url($canonicalUrl);
$categoryTree = get_category_tree();
$activeCategoryId = (int) $category['id'];
$isAllProducts = false;

$siblingCategories = [];
if (!empty($category['parent_id'])) {
    $sib = db()->prepare(
        'SELECT name, slug FROM categories WHERE parent_id = ? AND status = 1 AND id != ? ORDER BY sort_order, name LIMIT 8'
    );
    $sib->execute([(int) $category['parent_id'], (int) $category['id']]);
    $siblingCategories = $sib->fetchAll();
} else {
    $sib = db()->prepare(
        'SELECT name, slug FROM categories WHERE parent_id IS NULL AND status = 1 AND id != ? ORDER BY sort_order, name LIMIT 8'
    );
    $sib->execute([(int) $category['id']]);
    $siblingCategories = $sib->fetchAll();
}

$extraSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url_home()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => url_products()],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $category['name'], 'item' => $canonicalUrl],
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $pageTitle,
        'description' => $metaDescription,
        'url' => $canonicalUrl,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static function (array $faq): array {
            return [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }, $seo['faqs']),
    ],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span>
      <a href="<?= e(url_products()) ?>">All Statues</a> <span>/</span>
      <span><?= e($category['name']) ?></span>
    </nav>
    <h1>Buy <?= e($category['name']) ?> Marble Murti Online</h1>
    <p><?= e($seo['intro']) ?></p>
  </div>
</section>

<section class="section section--catalog">
  <div class="container layout-split">
    <?php require __DIR__ . '/includes/catalog-nav.php'; ?>

    <div class="catalog-main">
      <?php if ($children && !$category['parent_id']): ?>
        <div class="category-grid category-grid--subs">
          <?php
          $childFull = db()->prepare('SELECT * FROM categories WHERE parent_id = ? AND status = 1 ORDER BY sort_order, name');
          $childFull->execute([(int) $category['id']]);
          foreach ($childFull->fetchAll() as $sub):
          ?>
            <a class="category-card" href="<?= e(url_category($sub['slug'])) ?>">
              <div>
                <h3><?= e($sub['name']) ?></h3>
                <span><?= category_product_count((int) $sub['id']) ?> designs</span>
              </div>
              <strong>View collection →</strong>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="filter-bar filter-bar--static">
        <strong class="filter-bar__count"><?= count($products) ?> <?= e($category['name']) ?> marble statue<?= count($products) === 1 ? '' : 's' ?></strong>
        <a class="btn btn-whatsapp btn-sm" href="<?= e(whatsapp_link('Namaste! Please share price & size options for ' . $category['name'] . ' marble murtis.')) ?>" target="_blank" rel="noopener">Get <?= e($category['name']) ?> Price List</a>
      </div>

      <?php if (!$products): ?>
        <div class="empty-state">
          <p>No statues listed in this category yet. We craft custom <?= e($category['name']) ?> marble murtis on order.</p>
          <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! I need a custom ' . $category['name'] . ' marble statue.')) ?>" target="_blank" rel="noopener">Enquire on WhatsApp</a>
        </div>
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
      <h2><?= e($category['name']) ?> Marble Murti Collection in Alwar</h2>
      <p><?= e($seo['body']) ?></p>
      <p>
        Related searches:
        <?php
        $catKeywords = seo_category_keywords($category['name'], $category['slug']);
        foreach ($catKeywords as $i => $kw):
        ?>
          <a href="<?= e(url_search($kw)) ?>"><?= e($kw) ?></a><?= $i < count($catKeywords) - 1 ? ', ' : '' ?>
        <?php endforeach; ?>
        and <a href="<?= e(url_contact()) ?>">marble murti manufacturer Alwar</a>.
      </p>
      <?php if ($siblingCategories): ?>
        <h3>Explore other marble collections</h3>
        <div class="keyword-cloud__list keyword-cloud__list--compact">
          <?php foreach ($siblingCategories as $sibCat): ?>
            <a href="<?= e(url_category($sibCat['slug'])) ?>"><?= e($sibCat['name']) ?> Murti</a>
          <?php endforeach; ?>
          <a href="<?= e(url_products()) ?>">All Marble Statues</a>
        </div>
      <?php endif; ?>
    </article>
    <aside class="seo-content__side">
      <h3>FAQs about <?= e($category['name']) ?> Murtis</h3>
      <div class="faq-list">
        <?php foreach ($seo['faqs'] as $faq): ?>
          <details class="faq-item">
            <summary><?= e($faq['q']) ?></summary>
            <p><?= e($faq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! I want ' . $category['name'] . ' marble murti price list.')) ?>" target="_blank" rel="noopener" style="width:100%;">Ask <?= e($category['name']) ?> Price</a>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
