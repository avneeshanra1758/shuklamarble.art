<?php
require_once __DIR__ . '/includes/init.php';
$siteName = setting('site_name', APP_NAME);
$phone = setting('phone', '+91-9413437108');
$pageTitle = setting('seo_about_title', 'About Shukla Marble Art | Marble Murti Manufacturer Alwar, Rajasthan');
$metaDescription = setting('seo_about_description', setting('about_short'));
$metaKeywords = setting('seo_default_keywords');
$canonicalUrl = url_about();
enforce_pretty_url($canonicalUrl);
$productCount = (int) db()->query('SELECT COUNT(*) FROM products WHERE status = 1')->fetchColumn();
$extraSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url_home()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => $canonicalUrl],
        ],
    ],
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span> <span>About</span>
    </nav>
    <h1>About <?= e($siteName) ?></h1>
    <p>Traditional Makrana marble murti makers from Ramgarh, Alwar — sculpting divine idols for homes and temples across India.</p>
  </div>
</section>

<section class="section section--catalog">
  <div class="container about-grid">
    <article class="about-panel">
      <h2>Our Craft &amp; Heritage</h2>
      <p><?= nl2br(e(setting('about_full'))) ?></p>

      <div class="about-stats">
        <div class="about-stat">
          <strong><?= $productCount ?>+</strong>
          <span>Statue Designs</span>
        </div>
        <div class="about-stat">
          <strong>100%</strong>
          <span>Hand-Carved</span>
        </div>
        <div class="about-stat">
          <strong>Pan India</strong>
          <span>Safe Packing</span>
        </div>
      </div>

      <h3>What We Manufacture</h3>
      <p>We specialise in Ganesh marble statues, Hanuman Ji murtis, Durga Mata idols, Ram Darbar sets, Shiv Parvati Parivar, Kaal Bhairav, Khatu Shyam busts, Krishna, Lakshmi, Saraswati, spiritual guru statues, leader statues, and custom 3D marble portraits.</p>

      <h3>Why Buyers Trust Our Workshop</h3>
      <ul class="seo-bullets">
        <li>Direct manufacturer pricing from Ramgarh, Alwar — zero middlemen</li>
        <li>Authentic Makrana white and black marble with fine detailing</li>
        <li>Custom heights from 1.5 ft home mandir idols to grand temple statues</li>
        <li>Live photos &amp; video verification on WhatsApp before dispatch</li>
        <li>Reinforced wooden box packaging for safe transport across India</li>
      </ul>

      <div class="cta-row" style="margin-top:1.4rem;margin-bottom:0;">
        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! I want to know more about Shukla Marble Art statues.')) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
        <a class="btn btn-call" href="<?= e(call_link()) ?>">Call <?= e($phone) ?></a>
        <a class="btn btn-ghost" href="<?= e(url_products()) ?>">Browse Collection</a>
      </div>
    </article>

    <aside class="contact-card">
      <h2>Visit Our Workshop</h2>
      <div class="contact-list">
        <div class="contact-list__item">
          <span class="contact-list__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
          </span>
          <div>
            <strong>Address</strong>
            <span><?= e(setting('address')) ?></span>
          </div>
        </div>
        <div class="contact-list__item">
          <span class="contact-list__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
          </span>
          <div>
            <strong>Phone / WhatsApp</strong>
            <a href="<?= e(call_link()) ?>"><?= e($phone) ?></a>
          </div>
        </div>
        <div class="contact-list__item">
          <span class="contact-list__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </span>
          <div>
            <strong>Workshop Hours</strong>
            <span><?= e(setting('opening_hours')) ?></span>
          </div>
        </div>
        <div class="contact-list__item">
          <span class="contact-list__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
          </span>
          <div>
            <strong>Email</strong>
            <a href="<?= e(email_link()) ?>"><?= e(setting('email')) ?></a>
          </div>
        </div>
      </div>
      <a class="btn btn-primary" href="<?= e(maps_link()) ?>" target="_blank" rel="noopener" style="width:100%;">Get Directions on Google Maps</a>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
