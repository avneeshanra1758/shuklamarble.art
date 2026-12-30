<?php
require_once __DIR__ . '/includes/init.php';
$phone = setting('phone', '+91-9413437108');
$pageTitle = setting('seo_contact_title', 'Contact Shukla Marble Art | Call / WhatsApp Marble Murti Manufacturer Alwar');
$metaDescription = setting('seo_contact_description', 'Contact Shukla Marble Art in Ramgarh, Alwar. Call or WhatsApp ' . $phone . '.');
$metaKeywords = setting('seo_default_keywords');
$canonicalUrl = url_contact();
enforce_pretty_url($canonicalUrl);
$extraSchemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url_home()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => $canonicalUrl],
        ],
    ],
];
$flash = get_flash();
$mapLat = (float) setting('business_lat', '27.577764');
$mapLng = (float) setting('business_lng', '76.80349');
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--catalog">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url_home()) ?>">Home</a> <span>/</span> <span>Contact</span>
    </nav>
    <h1>Contact <?= e(setting('site_name')) ?></h1>
    <p>Call, WhatsApp, or send your requirement — receive factory pricing, photos, and pan-India delivery guidance fast.</p>
  </div>
</section>

<section class="section section--catalog">
  <div class="container contact-grid">
    <div class="contact-card">
      <h2>Direct Workshop Contact</h2>
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>

      <div class="cta-row cta-row--primary" style="margin-top:0.8rem;">
        <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link('Namaste! I want to discuss a marble statue order.')) ?>" target="_blank" rel="noopener">WhatsApp Now</a>
        <a class="btn btn-call btn-lg" href="<?= e(call_link()) ?>">Call <?= e($phone) ?></a>
      </div>

      <div class="contact-list">
        <div class="contact-list__item">
          <span class="contact-list__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
          </span>
          <div>
            <strong>Workshop Address</strong>
            <span><?= e(setting('address')) ?></span>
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
        <div class="contact-list__item">
          <span class="contact-list__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </span>
          <div>
            <strong>Opening Hours</strong>
            <span><?= e(setting('opening_hours')) ?></span>
          </div>
        </div>
      </div>

      <h3>Common Enquiries</h3>
      <ul class="seo-bullets">
        <li>Ganesh, Hanuman Ji &amp; Durga Mata marble murti price</li>
        <li>Ram Darbar &amp; Shiv Parvati temple-size sets</li>
        <li>Custom 3D portrait / memorial marble statues</li>
        <li>Wooden box packing &amp; pan-India delivery quote</li>
      </ul>

      <div class="map-embed">
        <iframe
          title="Shukla Marble Art Workshop Location Map"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          src="https://maps.google.com/maps?q=<?= e((string) $mapLat) ?>,<?= e((string) $mapLng) ?>&z=13&output=embed"
        ></iframe>
      </div>
      <p style="margin-top:0.65rem;margin-bottom:0;font-size:0.86rem;">
        <a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener" style="color:var(--gold-dark);font-weight:700;">Open full directions in Google Maps →</a>
      </p>
    </div>

    <div class="form-card">
      <h2 class="form-card__heading">Send Enquiry Form</h2>
      <p class="muted-copy">Your message is saved and opens directly in WhatsApp so we can reply with photos &amp; price quickly.</p>
      <form action="<?= BASE_URL ?>/enquiry.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="source" value="contact">
        <div class="form-grid">
          <label>Your Name *
            <input type="text" name="name" required placeholder="Your full name">
          </label>
          <label>Phone / WhatsApp *
            <input type="tel" name="phone" required placeholder="10-digit mobile number">
          </label>
          <label>City
            <input type="text" name="city" placeholder="e.g. Alwar, Jaipur, Delhi">
          </label>
          <label>Email (Optional)
            <input type="email" name="email" placeholder="you@example.com">
          </label>
          <label class="full">Your Requirement *
            <textarea name="message" required placeholder="Tell us which deity, height, finish, or custom statue you need..."></textarea>
          </label>
          <div class="full">
            <button class="btn btn-whatsapp btn-lg" type="submit" style="width:100%;">Send Enquiry to WhatsApp</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
