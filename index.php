<?php
require_once __DIR__ . '/includes/init.php';

$siteName = setting('site_name', APP_NAME);
$phone = setting('phone', '+91-9413437108');
$pageTitle = setting('seo_home_title', 'Shukla Marble Art | Buy Marble Statue & Murti Online from Alwar, Rajasthan');
$metaDescription = setting('seo_home_description', setting('about_short'));
$metaKeywords = setting('seo_home_keywords', setting('seo_default_keywords'));
$canonicalUrl = url_home();
$ogImage = BASE_URL . '/assets/img/hero-statue.jpg';

$homeFaqs = [
    [
        'q' => 'How can I buy a marble murti from Shukla Marble Art?',
        'a' => 'Simply tap WhatsApp or Call ' . $phone . ' on any statue page. Share your preferred height and delivery city — we send live photos, final factory price, and safe packing details immediately.',
    ],
    [
        'q' => 'Do you deliver marble statues across India?',
        'a' => 'Yes. From our Ramgarh, Alwar (Rajasthan) workshop, we arrange reinforced wooden-box packaging and pan-India transport for both home mandir and large temple statues.',
    ],
    [
        'q' => 'Are your statues made from genuine Makrana marble?',
        'a' => 'Yes. We specialise in authentic Makrana white marble and fine black marble idols carved by experienced Rajasthan artisans, suitable for temples, homes, and lifelong worship.',
    ],
    [
        'q' => 'Can I order a custom size or personalised 3D marble portrait?',
        'a' => 'Absolutely. Send a reference photo and desired height (1.5 ft to 6+ ft) on WhatsApp. We craft custom deity postures, temple sets, and lifelike human marble statues on order.',
    ],
];

$extraSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteName,
        'url' => url_home(),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => url_search() . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn(array $faq): array => [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ], $homeFaqs),
    ],
];

$featured = db()->query(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1 AND p.is_featured = 1
     ORDER BY p.is_featured DESC, p.id DESC"
)->fetchAll();

$allProducts = db()->query(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.sort_order AS category_sort
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1
     ORDER BY COALESCE(c.sort_order, 999), c.name ASC, p.is_featured DESC, p.name ASC"
)->fetchAll();

$productsByCategory = [];
foreach ($allProducts as $row) {
    $key = $row['category_slug'] ?: '_other';
    if (!isset($productsByCategory[$key])) {
        $productsByCategory[$key] = [
            'name' => $row['category_name'] ?: 'Other Marble Statues',
            'slug' => $row['category_slug'] ?: '',
            'count' => 0,
        ];
    }
    $productsByCategory[$key]['count']++;
}

$categoryTree = get_category_tree();

$catImgStmt = db()->prepare(
    "SELECT p.image
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     WHERE p.status = 1 AND (c.id = ? OR c.parent_id = ?)
     ORDER BY p.is_featured DESC, p.id DESC
     LIMIT 1"
);

$popularDeities = db()->query(
    "SELECT c.*,
      (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.status = 1) AS product_count,
      (SELECT p.image FROM products p WHERE p.category_id = c.id AND p.status = 1 ORDER BY p.is_featured DESC, p.id DESC LIMIT 1) AS image
     FROM categories c
     WHERE c.status = 1
       AND (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.status = 1) > 0
     ORDER BY product_count DESC, c.sort_order, c.name"
)->fetchAll();

$minPrice = (float) db()->query('SELECT MIN(price) FROM products WHERE status = 1')->fetchColumn();
$productCount = count($allProducts);
$flash = get_flash();

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero__grid">
    <div class="hero__content">
      <p class="hero__eyebrow"><?= e(setting('hero_eyebrow', 'Makrana Marble Manufacturer · Alwar, Rajasthan')) ?></p>
      <h1 class="hero__title">Handcrafted <em>Makrana Marble</em> Statues &amp; Murtis</h1>
      <p class="hero__text"><?= e(setting('hero_text', 'Buy authentic marble statues directly from our Ramgarh, Alwar workshop — factory-direct pricing, live WhatsApp photos, and safe pan-India delivery.')) ?></p>

      <div class="hero__actions">
        <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link(setting('whatsapp_default_message', 'Namaste! I want to buy a marble statue from Shukla Marble Art. Please share price list.'))) ?>" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
          Get Price on WhatsApp
        </a>
        <a class="btn btn-call btn-lg" href="<?= e(call_link()) ?>">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
          Call <?= e($phone) ?>
        </a>
      </div>

      <div class="hero__quick-deities" aria-label="Popular marble statue categories">
        <span class="hero__quick-label">Popular:</span>
        <a href="<?= e(url_category('ganesh-ji')) ?>">Ganesh Ji</a>
        <a href="<?= e(url_category('hanuman-ji')) ?>">Hanuman Ji</a>
        <a href="<?= e(url_category('durga-mata')) ?>">Durga Mata</a>
        <a href="<?= e(url_category('shiv-parvati')) ?>">Shiv Parvati</a>
        <a href="<?= e(url_category('ram-darbar')) ?>">Ram Darbar</a>
      </div>

      <div class="hero__stats">
        <div><strong><?= $productCount ?>+</strong><span>Ready &amp; Custom Designs</span></div>
        <div><strong><?= e(money($minPrice)) ?>+</strong><span>Factory Direct Price</span></div>
        <div><strong>Pan India</strong><span>Safe Wooden Packing</span></div>
      </div>
    </div>

    <div class="hero__visual">
      <div class="hero__frame">
        <div class="hero__frame-inner">
          <img
            src="<?= e(BASE_URL . '/assets/img/hero-statue.jpg') ?>"
            alt="Handcrafted Ram Darbar white Makrana marble murti by Shukla Marble Art Alwar"
            width="730"
            height="730"
            fetchpriority="high"
            decoding="sync"
          >
        </div>
        <div class="hero__float-badge hero__float-badge--top">
          <span class="hero__float-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 7.1-1.01L12 2z"/></svg>
          </span>
          <div>
            <strong>100% Hand-Carved</strong>
            <span>Authentic Alwar Artisans</span>
          </div>
        </div>
        <div class="hero__float-badge hero__float-badge--bottom">
          <span class="hero__float-icon hero__float-icon--wa" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
          </span>
          <div>
            <strong>Direct Manufacturer</strong>
            <span>Zero Middleman Pricing</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="trust-strip" aria-label="Why choose Shukla Marble Art">
  <div class="container trust-strip__grid">
    <div class="trust-strip__item reveal">
      <div class="trust-strip__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>
      </div>
      <div>
        <strong>Factory Direct</strong>
        <span>Ramgarh, Alwar workshop</span>
      </div>
    </div>
    <div class="trust-strip__item reveal">
      <div class="trust-strip__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L3 7v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-9-5z"/><path d="M9 12l2 2 4-4"/></svg>
      </div>
      <div>
        <strong>Makrana Marble</strong>
        <span>Premium hand-finished stone</span>
      </div>
    </div>
    <div class="trust-strip__item reveal">
      <div class="trust-strip__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
      </div>
      <div>
        <strong>Custom Sizes</strong>
        <span>1.5 ft to temple scale</span>
      </div>
    </div>
    <div class="trust-strip__item reveal">
      <div class="trust-strip__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/></svg>
      </div>
      <div>
        <strong>Safe Delivery</strong>
        <span>Reinforced box pan-India</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <p class="section-kicker">Collections</p>
        <h2>Shop Marble Statues by Category</h2>
        <p>Hand-carved Hindu god murtis, personalised marble portraits, spiritual gurus, leader statues, and home decor.</p>
      </div>
      <a class="btn btn-ghost" href="<?= e(url_products()) ?>">View all <?= $productCount ?> statues</a>
    </div>
    <div class="category-showcase">
      <?php foreach ($categoryTree as $cat):
          $catImgStmt->execute([(int) $cat['id'], (int) $cat['id']]);
          $imgRow = $catImgStmt->fetch();
          $img = $imgRow['image'] ?? null;
      ?>
        <a class="cat-tile reveal" href="<?= e(url_category($cat['slug'])) ?>">
          <div class="cat-tile__media">
            <img src="<?= e(product_image($img)) ?>" alt="<?= e($cat['name']) ?> marble statues collection" width="400" height="400" loading="lazy" decoding="async">
          </div>
          <div class="cat-tile__body">
            <h3><?= e($cat['name']) ?></h3>
            <span><?= category_product_count((int) $cat['id']) ?> designs</span>
            <em>Explore collection →</em>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tint">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <p class="section-kicker">Popular Deities</p>
        <h2>Most Requested Marble Murtis</h2>
        <p>Quickly browse our best-selling deity collections crafted for home mandirs and temples.</p>
      </div>
    </div>
    <div class="deity-grid">
      <?php foreach ($popularDeities as $deity): ?>
        <a class="deity-card reveal" href="<?= e(url_category($deity['slug'])) ?>">
          <img src="<?= e(product_image($deity['image'] ?? null)) ?>" alt="Buy <?= e($deity['name']) ?> marble murti online" width="150" height="150" loading="lazy" decoding="async">
          <div>
            <h3><?= e($deity['name']) ?></h3>
            <span><?= (int) $deity['product_count'] ?> design<?= (int) $deity['product_count'] === 1 ? '' : 's' ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="section" id="featured">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <p class="section-kicker">Bestsellers</p>
        <h2>Featured Marble Statues</h2>
        <p><?= count($featured) ?> hand-picked masterpieces ready for instant WhatsApp inquiry &amp; booking.</p>
      </div>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! Please share photos and prices of your featured marble statues.')) ?>" target="_blank" rel="noopener">Ask Featured Price</a>
    </div>
    <div class="product-grid">
      <?php foreach ($featured as $product): ?>
        <?php require __DIR__ . '/includes/product-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta-banner">
  <div class="container">
    <div class="cta-banner__inner reveal">
      <div>
        <p class="section-kicker section-kicker--light">Custom Sculpting</p>
        <h2>Need a Custom Size or Personalised Statue?</h2>
        <p>Send a reference photo, preferred height, and colour finish on WhatsApp. Our master artisans sculpt temple murtis and lifelike family portraits to order.</p>
      </div>
      <div class="cta-banner__actions">
        <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link('Namaste! I want to discuss a custom marble statue order.')) ?>" target="_blank" rel="noopener">Share Photo on WhatsApp</a>
        <a class="btn btn-ghost-light btn-lg" href="<?= e(call_link()) ?>">Call <?= e($phone) ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section" id="all-marble-murtis">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <p class="section-kicker">Complete Catalogue</p>
        <h2>Explore All <?= (int) $productCount ?> Marble Murtis</h2>
        <p>Filter smoothly by deity category below — tap any murti for full details or instant WhatsApp quote.</p>
      </div>
      <a class="btn btn-ghost" href="<?= e(url_products()) ?>">Open full shop</a>
    </div>

    <div class="catalog-tabs" role="tablist" aria-label="Filter statues by category">
      <button class="catalog-tab is-active" type="button" data-filter="all" role="tab" aria-selected="true">
        All Statues <span>(<?= $productCount ?>)</span>
      </button>
      <?php foreach ($productsByCategory as $key => $group):
          if ($group['slug'] === '') continue;
      ?>
        <button class="catalog-tab" type="button" data-filter="<?= e($group['slug']) ?>" role="tab" aria-selected="false">
          <?= e($group['name']) ?> <span>(<?= (int) $group['count'] ?>)</span>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="product-grid" id="homeCatalogGrid">
      <?php foreach ($allProducts as $product): ?>
        <?php require __DIR__ . '/includes/product-card.php'; ?>
      <?php endforeach; ?>
    </div>

    <div class="catalog-tab-footer">
      <button class="btn btn-ghost" type="button" id="homeShowMoreBtn" style="display:none;">Show All <?= $productCount ?> Statues</button>
      <a class="btn btn-primary" href="<?= e(url_products()) ?>">Browse Full Shop &amp; Sort</a>
    </div>
  </div>
</section>

<section class="section section--tint">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <p class="section-kicker">Simple Process</p>
        <h2>How to Order Your Marble Murti</h2>
        <p>Transparent, factory-direct ordering from our Alwar workshop to your doorstep anywhere in India.</p>
      </div>
    </div>
    <div class="steps-grid">
      <div class="step-card reveal">
        <div class="step-card__num">1</div>
        <h3>Choose Design or Send Photo</h3>
        <p>Pick any murti from our collection or share a custom reference photo with your required height and finish.</p>
      </div>
      <div class="step-card reveal">
        <div class="step-card__num">2</div>
        <h3>Get Quote &amp; Live Video</h3>
        <p>Receive factory-direct pricing, marble quality confirmation, and photos/video directly on WhatsApp or call.</p>
      </div>
      <div class="step-card reveal">
        <div class="step-card__num">3</div>
        <h3>Safe Pan-India Delivery</h3>
        <p>Each statue is carefully cushioned in reinforced wooden packing and dispatched safely to your home or temple.</p>
      </div>
    </div>
  </div>
</section>

<section class="section" id="quick-quote">
  <div class="container">
    <div class="lead-panel reveal">
      <div class="lead-panel__copy">
        <p class="section-kicker">Instant Callback &amp; Quote</p>
        <h2>Get Latest Price &amp; Photos on WhatsApp</h2>
        <p>Tell us which deity, size, or custom statue you need. Our workshop responds quickly with honest direct pricing.</p>
        <ul class="lead-perks">
          <li>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
            Direct manufacturer quote — no commission
          </li>
          <li>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
            Available size options &amp; custom carving advice
          </li>
          <li>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
            Packing &amp; delivery estimate for your city
          </li>
        </ul>
      </div>

      <div class="form-card" style="box-shadow:none;border-color:var(--line-gold);">
        <?php if ($flash): ?>
          <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <form action="<?= BASE_URL ?>/enquiry.php" method="post">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="source" value="home_callback">
          <div class="form-grid">
            <label>Your Name *
              <input type="text" name="name" required placeholder="e.g. Rajesh Sharma">
            </label>
            <label>Phone / WhatsApp *
              <input type="tel" name="phone" required placeholder="10-digit mobile number">
            </label>
            <label>Delivery City
              <input type="text" name="city" placeholder="e.g. Jaipur, Delhi, Mumbai">
            </label>
            <label>Email (Optional)
              <input type="email" name="email" placeholder="you@example.com">
            </label>
            <label class="full">Which Statue &amp; Size Do You Need?
              <textarea name="message" placeholder="e.g. 2.5 ft Hanuman Ji marble murti or custom 3 ft Ganesh Ji..."></textarea>
            </label>
            <div class="full">
              <button class="btn btn-whatsapp btn-lg" type="submit" style="width:100%;">
                Send Quote Request to WhatsApp
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="section section--tint">
  <div class="container seo-block reveal">
    <div class="seo-block__main">
      <h2><?= e(setting('homepage_seo_heading', 'Trusted Marble Murti Manufacturer in Alwar, Rajasthan')) ?></h2>
      <?php
      $seoParas = preg_split("/\n\s*\n/", trim((string) setting('homepage_seo_text', ''))) ?: [];
      if (!$seoParas || $seoParas === ['']) {
          $seoParas = [
              $siteName . ' is a distinguished marble murti manufacturer in Ramgarh, Alwar (Rajasthan), crafting authentic Makrana white marble statues of Hindu gods and goddesses for temples, home mandirs, and spiritual gifting.',
              'From finely detailed Ganesh Ji, Hanuman Ji, Durga Mata, Ram Darbar, and Shiv Parvati idols to lifelike personalised 3D marble statues, every sculpture is carved with devotion and inspected before dispatch.',
          ];
      }
      foreach ($seoParas as $para):
      ?>
        <p><?= nl2br(e(trim($para))) ?></p>
      <?php endforeach; ?>
      <p>
        Browse collections:
        <a href="<?= e(url_category('ganesh-ji')) ?>">Ganesh Ji</a>,
        <a href="<?= e(url_category('hanuman-ji')) ?>">Hanuman Ji</a>,
        <a href="<?= e(url_category('durga-mata')) ?>">Durga Mata</a>,
        <a href="<?= e(url_category('ram-darbar')) ?>">Ram Darbar</a>,
        <a href="<?= e(url_category('shiv-parvati')) ?>">Shiv Parvati</a>,
        <a href="<?= e(url_category('khatu-shyam-ji')) ?>">Khatu Shyam Ji</a>
        and <a href="<?= e(url_products()) ?>">all marble statues</a>.
      </p>
    </div>

    <aside class="seo-block__side">
      <h3>Frequently Asked Questions</h3>
      <div class="faq-list">
        <?php foreach ($homeFaqs as $faq): ?>
          <details class="faq-item">
            <summary><?= e($faq['q']) ?></summary>
            <p><?= e($faq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
      <a class="btn btn-call" href="<?= e(call_link()) ?>" style="width:100%;">Talk to Workshop: <?= e($phone) ?></a>
    </aside>
  </div>
</section>

<section class="section section--compact">
  <div class="container keyword-cloud reveal">
    <h2>Popular Marble Murti Searches</h2>
    <p class="keyword-cloud__intro">Explore trending marble statue searches from temple trusts and home buyers across India.</p>
    <div class="keyword-cloud__list">
      <?php foreach (parse_link_cloud() as $chip): ?>
        <a href="<?= e($chip['url']) ?>"><?= e($chip['label']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
