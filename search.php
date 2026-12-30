<?php
require_once __DIR__ . '/includes/init.php';

$q = trim($_GET['q'] ?? '');
$site = setting('site_name', 'Shukla Marble Art');
$pageTitle = $q !== ''
    ? ('Buy ' . $q . ' | Marble Murti Search | ' . $site)
    : ('Search Marble Murti & Statues | ' . $site);
$metaDescription = $q !== ''
    ? ('Search results for "' . $q . '" at ' . $site . ', Alwar. Buy handcrafted Makrana marble murti online via WhatsApp.')
    : ('Search Ganesh, Hanuman, Durga, Ram Darbar and custom marble statues from Shukla Marble Art, Alwar.');
$metaKeywords = $q !== ''
    ? ($q . ', buy ' . $q . ' online, marble murti Alwar, Makrana marble statue, ' . $site)
    : 'search marble murti, buy marble statue online, Makrana marble idol Alwar';
$canonicalUrl = url_search($q);
enforce_pretty_url(url_search());
if ($q !== '') {
    $metaRobots = 'noindex, follow';
}

$products = [];
if ($q !== '') {
    $stmt = db()->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.status = 1 AND (p.name LIKE ? OR p.short_desc LIKE ? OR p.description LIKE ? OR c.name LIKE ?)
         ORDER BY p.is_featured DESC, p.name ASC"
    );
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like, $like, $like]);
    $products = $stmt->fetchAll();
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span> <span>Search</span>
    </nav>
    <h1><?= $q !== '' ? e('Results for "' . $q . '"') : 'Search Marble Murti' ?></h1>
    <p><?= $q !== '' ? (count($products) . ' marble statue' . (count($products) === 1 ? '' : 's') . ' found. Tap WhatsApp for instant price &amp; size details.') : 'Search by deity name, height, or statue style.' ?></p>
  </div>
</section>

<section class="section section--catalog">
  <div class="container">
    <form class="filter-bar filter-bar--search" method="get" action="<?= e(url_search()) ?>">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search Ganesh, Durga, Hanuman, Ram Darbar..." aria-label="Search marble statues">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <?php if ($q === ''): ?>
      <div class="empty-state">
        <p>Type a deity or product keyword to search — e.g. Ganesh marble statue, Hanuman murti, Durga Mata.</p>
        <div class="keyword-cloud__list keyword-cloud__list--compact" style="justify-content:center;margin-top:1rem;">
          <?php foreach (['Ganesh', 'Hanuman', 'Durga Mata', 'Ram Darbar', 'Shiv Parvati', 'Kaal Bhairav', 'Khatu Shyam', 'Saraswati', 'Lakshmi', 'Krishna'] as $kw): ?>
            <a href="<?= e(url_search($kw)) ?>"><?= e($kw) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php elseif (!$products): ?>
      <div class="empty-state">
        <p>No statues matched “<?= e($q) ?>”. Share your requirement on WhatsApp — we craft custom designs on order.</p>
        <div class="cta-row" style="justify-content:center;margin-top:1rem;margin-bottom:0;">
          <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! I am looking for: ' . $q . '. Please share availability and price.')) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
          <a class="btn btn-ghost" href="<?= e(url_products()) ?>">Browse All Statues</a>
        </div>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $product): ?>
          <?php require __DIR__ . '/includes/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
