<?php
require_once __DIR__ . '/includes/init.php';

$slug = trim($_GET['slug'] ?? '');
$stmt = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.slug = ? AND p.status = 1
     LIMIT 1"
);
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Statue Not Found | ' . setting('site_name');
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container empty-state">This marble statue could not be found. <a href="' . e(url_products()) . '">Browse all statues →</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$hasSale = !empty($product['sale_price']) && (float) $product['sale_price'] > 0 && (float) $product['sale_price'] < (float) $product['price'];
$price = $hasSale ? (float) $product['sale_price'] : (float) $product['price'];
$seo = build_product_seo($product);
$pageTitle = $seo['title'];
$metaDescription = $seo['description'];
$metaKeywords = $seo['keywords'];
$canonicalUrl = url_product($product['slug']);
enforce_pretty_url($canonicalUrl);
$ogImage = product_image($product['image']);
$ogType = 'product';
$phone = setting('phone', '+91-9413437108');

$faqEntities = [];
foreach ($seo['faqs'] as $faq) {
    $faqEntities[] = [
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $faq['a'],
        ],
    ];
}

$productSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'image' => [$ogImage],
    'description' => $seo['description'],
    'sku' => $product['sku'] ?: ('SMA-' . $product['id']),
    'mpn' => 'SMA-' . $product['id'],
    'category' => $product['category_name'] ?? 'Marble Statue',
    'material' => $seo['material'],
    'brand' => ['@type' => 'Brand', 'name' => setting('site_name')],
    'manufacturer' => [
        '@type' => 'Organization',
        'name' => setting('site_name'),
        'address' => setting('address'),
    ],
    'offers' => [
        '@type' => 'Offer',
        'url' => $canonicalUrl,
        'priceCurrency' => 'INR',
        'price' => (float) $price,
        'availability' => 'https://schema.org/InStock',
        'itemCondition' => 'https://schema.org/NewCondition',
        'seller' => ['@type' => 'Organization', 'name' => setting('site_name')],
    ],
];

$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_values(array_filter([
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => url_home(),
        ],
        !empty($product['category_slug']) ? [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => $product['category_name'],
            'item' => url_category($product['category_slug']),
        ] : null,
        [
            '@type' => 'ListItem',
            'position' => !empty($product['category_slug']) ? 3 : 2,
            'name' => $product['name'],
            'item' => $canonicalUrl,
        ],
    ])),
];

$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqEntities,
];

$extraSchemas = [$breadcrumbSchema, $faqSchema];

$related = [];
$prevProduct = null;
$nextProduct = null;
if ($product['category_id']) {
    $rel = db()->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.status = 1 AND p.category_id = ? AND p.id != ?
         ORDER BY p.is_featured DESC, p.id DESC LIMIT 8"
    );
    $rel->execute([(int) $product['category_id'], (int) $product['id']]);
    $related = $rel->fetchAll();

    $siblings = db()->prepare(
        "SELECT id, name, slug FROM products
         WHERE status = 1 AND category_id = ?
         ORDER BY id ASC"
    );
    $siblings->execute([(int) $product['category_id']]);
    $sibRows = $siblings->fetchAll();
    foreach ($sibRows as $i => $row) {
        if ((int) $row['id'] === (int) $product['id']) {
            $prevProduct = $sibRows[$i - 1] ?? null;
            $nextProduct = $sibRows[$i + 1] ?? null;
            break;
        }
    }
}

$alsoViewed = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1 AND p.id != ?
       AND (? = 0 OR p.category_id IS NULL OR p.category_id != ?)
     ORDER BY p.is_featured DESC, p.id DESC
     LIMIT 4"
);
$alsoViewed->execute([
    (int) $product['id'],
    (int) ($product['category_id'] ?? 0),
    (int) ($product['category_id'] ?? 0),
]);
$alsoViewed = $alsoViewed->fetchAll();

$exploreCategories = db()->query(
    "SELECT slug, name FROM categories
     WHERE status = 1 AND parent_id IS NOT NULL
     ORDER BY sort_order, name
     LIMIT 10"
)->fetchAll();

$currentProduct = $product;
$flash = get_flash();
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span>
      <?php if (!empty($currentProduct['category_slug'])): ?>
        <a href="<?= e(url_category($currentProduct['category_slug'])) ?>"><?= e($currentProduct['category_name']) ?></a> <span>/</span>
      <?php else: ?>
        <a href="<?= e(url_products()) ?>">All Statues</a> <span>/</span>
      <?php endif; ?>
      <span><?= e($currentProduct['name']) ?></span>
    </nav>
  </div>
</section>

<section class="section section--catalog">
  <div class="container product-detail">
    <div class="product-detail__media-wrap">
      <div class="product-detail__media" data-lightbox-src="<?= e($ogImage) ?>" data-lightbox-alt="<?= e($seo['alt']) ?>" tabindex="0" role="button" aria-label="Zoom statue image">
        <img
          src="<?= e($ogImage) ?>"
          alt="<?= e($seo['alt']) ?>"
          width="800"
          height="800"
          fetchpriority="high"
          decoding="sync"
        >
        <span class="zoom-hint" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M11 8v6M8 11h6"/></svg>
          Tap to zoom
        </span>
      </div>

      <div class="media-trust-row">
        <div class="media-trust-pill">
          Alwar Made
          <span>Direct workshop</span>
        </div>
        <div class="media-trust-pill">
          Hand-Carved
          <span>Authentic marble</span>
        </div>
        <div class="media-trust-pill">
          Safe Packing
          <span>Pan-India delivery</span>
        </div>
      </div>
    </div>

    <div class="product-detail__info">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>

      <?php if (!empty($currentProduct['category_slug'])): ?>
        <p class="product-kicker">
          <a href="<?= e(url_category($currentProduct['category_slug'])) ?>"><?= e($currentProduct['category_name']) ?> Marble Murti</a>
        </p>
      <?php else: ?>
        <p class="product-kicker">Handcrafted Marble Statue</p>
      <?php endif; ?>

      <h1><?= e($seo['h1']) ?></h1>

      <div class="product-price-box">
        <p class="price"><?= e(money($price)) ?></p>
        <?php if ($hasSale): ?>
          <span class="price-mrp"><?= e(money($currentProduct['price'])) ?></span>
        <?php endif; ?>
        <span class="price-note">Factory Direct · Confirm on WhatsApp</span>
      </div>

      <p class="product-lead"><?= e($seo['intro']) ?></p>

      <div class="cta-row cta-row--primary">
        <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link(buy_whatsapp_message($currentProduct))) ?>" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
          Buy on WhatsApp
        </a>
        <a class="btn btn-call btn-lg" href="<?= e(call_link()) ?>">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
          Call <?= e($phone) ?>
        </a>
      </div>

      <div class="size-inquiry">
        <span class="size-inquiry__label">Ask Price for Different Size (Opens WhatsApp)</span>
        <div class="size-pills">
          <?php foreach (['1.5 Ft', '2 Ft', '2.5 Ft', '3 Ft', '4 Ft', 'Custom Size'] as $sz): ?>
            <a
              class="size-pill"
              href="<?= e(whatsapp_link('Namaste! Please share price & availability for "' . $currentProduct['name'] . '" in size: ' . $sz . '. Link: ' . $canonicalUrl)) ?>"
              target="_blank"
              rel="noopener"
            ><?= e($sz) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="spec-table">
        <div class="spec-item">
          <small>Material</small>
          <strong><?= e($seo['material']) ?></strong>
        </div>
        <div class="spec-item">
          <small>Approx. Size</small>
          <strong><?= e($seo['size'] !== '' ? $seo['size'] : 'Custom Sizes') ?></strong>
        </div>
        <div class="spec-item">
          <small>Collection</small>
          <strong><?= e($seo['category_label']) ?></strong>
        </div>
        <div class="spec-item">
          <small>Origin</small>
          <strong>Ramgarh, Alwar (RJ)</strong>
        </div>
        <div class="spec-item">
          <small>Packaging</small>
          <strong>Wooden Safety Box</strong>
        </div>
        <div class="spec-item">
          <small>Availability</small>
          <strong>Ready / Made to Order</strong>
        </div>
      </div>

      <div class="share-row">
        <span>Share:</span>
        <button class="share-btn" type="button" data-copy-url="<?= e($canonicalUrl) ?>">Copy Link</button>
        <a class="share-btn" href="<?= e('https://wa.me/?text=' . rawurlencode('Check out this marble statue: ' . $currentProduct['name'] . ' — ' . $canonicalUrl)) ?>" target="_blank" rel="noopener">Share on WhatsApp</a>
        <?php if (!empty($currentProduct['category_slug'])): ?>
          <a class="share-btn" href="<?= e(url_category($currentProduct['category_slug'])) ?>">All <?= e($currentProduct['category_name']) ?> →</a>
        <?php endif; ?>
      </div>

      <div class="form-card" id="enquiry-form">
        <h2 class="form-card__heading">Request Live Photos &amp; Delivery Quote</h2>
        <p class="muted-copy">Submit your details — we save your enquiry and open WhatsApp instantly with everything filled.</p>
        <form action="<?= BASE_URL ?>/enquiry.php" method="post">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="product_id" value="<?= (int) $currentProduct['id'] ?>">
          <input type="hidden" name="source" value="product">
          <div class="form-grid">
            <label>Your Name *
              <input type="text" name="name" required placeholder="Your full name">
            </label>
            <label>Phone / WhatsApp *
              <input type="tel" name="phone" required placeholder="10-digit mobile">
            </label>
            <label>City
              <input type="text" name="city" placeholder="Delivery city">
            </label>
            <label>Email
              <input type="email" name="email" placeholder="Optional">
            </label>
            <label class="full">Size / Customisation Notes
              <textarea name="message" placeholder="Preferred height, colour finish, temple or home use, quantity..."></textarea>
            </label>
            <div class="full">
              <button class="btn btn-whatsapp btn-lg" type="submit" style="width:100%;">Send Enquiry to WhatsApp</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="section section--compact section--tint">
  <div class="container seo-content">
    <article class="seo-content__main">
      <h2>About This <?= e($seo['category_label']) ?> Marble Murti</h2>
      <p><?= e($seo['body']) ?></p>

      <h3>Craftsmanship &amp; Ordering Highlights</h3>
      <ul class="seo-bullets">
        <?php foreach ($seo['bullets'] as $bullet): ?>
          <li><?= e($bullet) ?></li>
        <?php endforeach; ?>
      </ul>

      <h3>Related Searches</h3>
      <div class="keyword-cloud__list keyword-cloud__list--compact">
        <?php foreach ($seo['keyword_chips'] as $chip): ?>
          <a href="<?= e($chip['url']) ?>"><?= e($chip['label']) ?></a>
        <?php endforeach; ?>
      </div>

      <?php if ($exploreCategories): ?>
        <h3>Explore More Deity Collections</h3>
        <div class="keyword-cloud__list keyword-cloud__list--compact">
          <?php foreach ($exploreCategories as $exCat): ?>
            <a href="<?= e(url_category($exCat['slug'])) ?>"><?= e($exCat['name']) ?> Murti</a>
          <?php endforeach; ?>
          <a href="<?= e(url_products()) ?>">All Marble Statues</a>
        </div>
      <?php endif; ?>
    </article>

    <aside class="seo-content__side">
      <h3>Frequently Asked Questions</h3>
      <div class="faq-list">
        <?php foreach ($seo['faqs'] as $faq): ?>
          <details class="faq-item">
            <summary><?= e($faq['q']) ?></summary>
            <p><?= e($faq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link(buy_whatsapp_message($currentProduct))) ?>" target="_blank" rel="noopener" style="width:100%;">Ask Price on WhatsApp</a>

      <?php if ($prevProduct || $nextProduct): ?>
        <div class="product-pager">
          <?php if ($prevProduct): ?>
            <a href="<?= e(url_product($prevProduct['slug'])) ?>">← <?= e($prevProduct['name']) ?></a>
          <?php endif; ?>
          <?php if ($nextProduct): ?>
            <a href="<?= e(url_product($nextProduct['slug'])) ?>"><?= e($nextProduct['name']) ?> →</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php if ($related): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="section-kicker">Same Collection</p>
        <h2>More <?= e($currentProduct['category_name'] ?? 'Marble') ?> Statues</h2>
        <p>Compare similar designs handcrafted by our Alwar artisans.</p>
      </div>
      <?php if (!empty($currentProduct['category_slug'])): ?>
        <a class="btn btn-ghost" href="<?= e(url_category($currentProduct['category_slug'])) ?>">View all <?= e($currentProduct['category_name']) ?></a>
      <?php endif; ?>
    </div>
    <div class="product-grid">
      <?php foreach ($related as $relatedProduct): ?>
        <?php $product = $relatedProduct; require __DIR__ . '/includes/product-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($alsoViewed): ?>
<section class="section section--compact section--tint">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="section-kicker">You May Also Like</p>
        <h2>Popular Marble Murtis</h2>
        <p>Handpicked temple and home mandir statues from other collections.</p>
      </div>
      <a class="btn btn-ghost" href="<?= e(url_products()) ?>">Browse All Statues</a>
    </div>
    <div class="product-grid">
      <?php foreach ($alsoViewed as $relatedProduct): ?>
        <?php $product = $relatedProduct; require __DIR__ . '/includes/product-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php $product = $currentProduct; require __DIR__ . '/includes/footer.php'; ?>
