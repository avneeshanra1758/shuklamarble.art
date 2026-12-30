<?php
$categoryTree = $categoryTree ?? get_category_tree();
$siteName = setting('site_name', APP_NAME);
$phone = setting('phone', '+91-9413437108');
$email = setting('email', 'info@shuklamarbleart.com');
$address = setting('address', 'Near Sarheta Mod (Turn), Delhi-Alwar Road, Ramgarh, Alwar, Rajasthan-301026');
$hours = setting('opening_hours', '9:00 AM to 6:00 PM');
$aboutShort = setting('about_short', 'Handcrafted Makrana marble statues & murtis from Alwar, Rajasthan.');
$socialLinks = footer_social_links();
$logoFooterUrl = BASE_URL . '/assets/img/logo-header.jpg';

$deityLinks = [];
foreach ($categoryTree as $cat) {
    foreach ($cat['children'] as $child) {
        $deityLinks[] = $child;
    }
}

$quickQuoteTarget = $isHome ? '#quick-quote' : (file_exists(ROOT_PATH . '/contact.php') ? url_contact() : '#main-content');
if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'product.php') {
    $quickQuoteTarget = '#enquiry-form';
}
$waFloatMsg = 'Namaste! I want to enquire about marble statues from Shukla Marble Art.';
if (!empty($product) && is_array($product) && isset($product['name'], $product['slug'])) {
    $waFloatMsg = buy_whatsapp_message($product);
}
?>
  </main>

  <footer class="site-footer" itemscope itemtype="https://schema.org/LocalBusiness">
    <meta itemprop="name" content="<?= e($siteName) ?>">
    <meta itemprop="telephone" content="<?= e($phone) ?>">
    <meta itemprop="email" content="<?= e($email) ?>">
    <meta itemprop="image" content="<?= e($logoFooterUrl) ?>">
    <meta itemprop="url" content="<?= e(url_home()) ?>">

    <div class="container footer__main">
      <div class="footer__brand">
        <a class="brand brand--footer" href="<?= e(url_home()) ?>" itemprop="url">
          <img class="brand__logo brand__logo--footer" src="<?= e($logoFooterUrl) ?>" alt="<?= e($siteName) ?> - Marble Murti Manufacturer Alwar" width="640" height="213" loading="lazy" decoding="async">
        </a>
        <p class="footer-brand__text" itemprop="description"><?= e($aboutShort) ?></p>

        <ul class="footer-contact-list">
          <li><a href="<?= e(call_link()) ?>" itemprop="telephone"><?= e($phone) ?></a></li>
          <li><a href="<?= e(whatsapp_link('Namaste! I want to enquire about marble statues.')) ?>" target="_blank" rel="noopener">WhatsApp Quick Quote</a></li>
          <li><a href="<?= e(email_link($email)) ?>" itemprop="email"><?= e($email) ?></a></li>
        </ul>

        <?php if ($socialLinks): ?>
          <div class="footer-social" aria-label="Connect with us">
            <div class="footer-social__list">
              <?php foreach ($socialLinks as $social): ?>
                <a
                  class="footer-social__link footer-social__link--<?= e($social['icon']) ?>"
                  href="<?= e($social['url']) ?>"
                  <?= str_starts_with($social['url'], 'http') ? 'target="_blank" rel="noopener"' : '' ?>
                  aria-label="<?= e($social['label']) ?>"
                >
                  <?php if ($social['icon'] === 'whatsapp'): ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
                  <?php elseif ($social['icon'] === 'call'): ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
                  <?php elseif ($social['icon'] === 'email'): ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5L4 8V6l8 5 8-5v2z"/></svg>
                  <?php elseif ($social['icon'] === 'maps'): ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5z"/></svg>
                  <?php elseif ($social['icon'] === 'facebook'): ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg>
                  <?php elseif ($social['icon'] === 'instagram'): ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm5 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6.5-.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2zM12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z"/></svg>
                  <?php else: ?>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M10 15l5.2-3L10 9v6zm12-3c0 5.5-4.5 10-10 10S2 17.5 2 12 6.5 2 12 2s10 4.5 10 10z"/></svg>
                  <?php endif; ?>
                  <span><?= e($social['label']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <details class="footer-acc footer__col" data-footer-acc open>
        <summary class="footer-acc__summary">Quick Links</summary>
        <div class="footer-acc__body">
          <h4 class="footer-acc__title">Quick Links</h4>
          <ul>
            <li><a href="<?= e(url_home()) ?>">Home</a></li>
            <li><a href="<?= e(url_products()) ?>">All Marble Statues</a></li>
            <li><a href="<?= e(url_about()) ?>">About Our Workshop</a></li>
            <li><a href="<?= e(url_contact()) ?>">Contact &amp; Enquiry</a></li>
            <li><a href="<?= e(url_search()) ?>">Search Murti</a></li>
            <li><a href="<?= e(url_sitemap_html()) ?>">Sitemap Directory</a></li>
            <li><a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener">Google Maps Directions</a></li>
          </ul>
          <h4 class="footer__subhead">Buyer Help</h4>
          <ul>
            <li><a href="<?= e(whatsapp_link('Namaste! Please share marble murti price list and sizes.')) ?>" target="_blank" rel="noopener">Price List on WhatsApp</a></li>
            <li><a href="<?= e(whatsapp_link('Namaste! I need a custom marble statue. Please guide.')) ?>" target="_blank" rel="noopener">Custom Statue Order</a></li>
            <li><a href="<?= e(call_link()) ?>">Call Workshop Now</a></li>
          </ul>
        </div>
      </details>

      <details class="footer-acc footer__col" data-footer-acc open>
        <summary class="footer-acc__summary">Collections</summary>
        <div class="footer-acc__body">
          <h4 class="footer-acc__title">Collections</h4>
          <ul>
            <?php foreach ($categoryTree as $cat): ?>
              <li><a href="<?= e(url_category($cat['slug'])) ?>"><?= e($cat['name']) ?></a></li>
            <?php endforeach; ?>
            <li><a href="<?= e(url_products()) ?>">Browse All Designs</a></li>
          </ul>
        </div>
      </details>

      <details class="footer-acc footer__col" data-footer-acc open>
        <summary class="footer-acc__summary">Popular Deities</summary>
        <div class="footer-acc__body">
          <h4 class="footer-acc__title">Popular Deities</h4>
          <ul>
            <?php foreach (array_slice($deityLinks, 0, 11) as $deity): ?>
              <li><a href="<?= e(url_category($deity['slug'])) ?>"><?= e($deity['name']) ?> Murti</a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </details>

      <details class="footer-acc footer__order" data-footer-acc open>
        <summary class="footer-acc__summary">Order Direct</summary>
        <div class="footer-acc__body">
          <h4 class="footer-acc__title">Direct Workshop Order</h4>
          <p>Share statue name, size or photo on WhatsApp to get factory price, live photos and pan-India delivery quote.</p>
          <div class="footer-cta">
            <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Namaste! I want to order a marble statue from Shukla Marble Art.')) ?>" target="_blank" rel="noopener">WhatsApp Quote</a>
            <a class="btn btn-light" href="<?= e(call_link()) ?>">Call Now</a>
          </div>
          <address class="footer-nap" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
            <strong>Workshop Address</strong>
            <span itemprop="streetAddress"><?= e($address) ?></span>
            <meta itemprop="addressLocality" content="Alwar">
            <meta itemprop="addressRegion" content="Rajasthan">
            <meta itemprop="postalCode" content="301026">
            <meta itemprop="addressCountry" content="IN">
          </address>
          <p class="footer-hours"><strong>Hours:</strong> <span itemprop="openingHours" content="Mo-Su 09:00-18:00"><?= e($hours) ?></span></p>
        </div>
      </details>
    </div>

    <div class="footer__seo">
      <div class="container">
        <details class="footer-acc footer-acc--seo" data-footer-acc open>
          <summary class="footer-acc__summary">Marble Murti Manufacturer in Alwar</summary>
          <div class="footer-acc__body">
            <h4 class="footer-acc__title">Handcrafted Makrana Marble Murti Manufacturer in Alwar, Rajasthan</h4>
            <p>
              <strong><?= e($siteName) ?></strong> creates authentic Makrana white and black marble idols for temples, homes and memorials.
              Popular collections include
              <a href="<?= e(url_category('ganesh-ji')) ?>">Ganesh Ji marble statues</a>,
              <a href="<?= e(url_category('hanuman-ji')) ?>">Hanuman Ji murtis</a>,
              <a href="<?= e(url_category('durga-mata')) ?>">Durga Mata statues</a>,
              <a href="<?= e(url_category('ram-darbar')) ?>">Ram Darbar</a>,
              <a href="<?= e(url_category('shiv-parvati')) ?>">Shiv Parvati Parivar</a>,
              <a href="<?= e(url_category('bhairav-ji')) ?>">Kaal Bhairav idols</a>,
              <a href="<?= e(url_category('khatu-shyam-ji')) ?>">Khatu Shyam marble busts</a>,
              <a href="<?= e(url_category('krishna-bhagvan')) ?>">Krishna statues</a>,
              <a href="<?= e(url_category('mata-lakshmi')) ?>">Lakshmi idols</a>,
              <a href="<?= e(url_category('saraswati-mata')) ?>">Saraswati murtis</a> and
              <a href="<?= e(url_category('personalised-statues')) ?>">custom 3D marble portraits</a>.
              Call <a href="<?= e(call_link()) ?>"><?= e($phone) ?></a> or visit Ramgarh, Alwar (<a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener">directions</a>).
            </p>
          </div>
        </details>
      </div>
    </div>

    <div class="footer__bottom">
      <div class="container footer__bottom-inner">
        <p>&copy; <?= date('Y') ?> <?= e($siteName) ?>. All rights reserved. · Ramgarh, Alwar, Rajasthan</p>
        <div class="footer__bottom-links">
          <a href="<?= e(url_about()) ?>">About</a>
          <a href="<?= e(url_contact()) ?>">Contact</a>
          <a href="<?= e(url_products()) ?>">All Statues</a>
          <a href="<?= e(url_sitemap_html()) ?>">Sitemap</a>
          <a href="<?= e(url_sitemap_xml()) ?>">XML</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Desktop floating CTA buttons -->
  <div class="float-cta" aria-label="Quick contact">
    <a class="float-cta__call" href="<?= e(call_link()) ?>" aria-label="Call <?= e($phone) ?>" title="Call <?= e($phone) ?>">
      <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
    </a>
    <a class="float-cta__wa" href="<?= e(whatsapp_link($waFloatMsg)) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" title="WhatsApp Quote">
      <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
    </a>
  </div>

  <!-- Mobile sticky conversion bar -->
  <nav class="mobile-lead-bar" aria-label="Quick order actions">
    <div class="mobile-lead-bar__grid">
      <a class="mobile-lead-bar__btn mobile-lead-bar__btn--call" href="<?= e(call_link()) ?>">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
        Call Now
      </a>
      <a class="mobile-lead-bar__btn mobile-lead-bar__btn--wa" href="<?= e(whatsapp_link($waFloatMsg)) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
        WhatsApp
      </a>
      <a class="mobile-lead-bar__btn mobile-lead-bar__btn--quote" href="<?= e($quickQuoteTarget) ?>">
        Get Quote
      </a>
    </div>
  </nav>

  <!-- Product image lightbox -->
  <div class="lightbox" id="imageLightbox" role="dialog" aria-modal="true" aria-label="Statue image preview" aria-hidden="true">
    <button class="lightbox__close" id="lightboxClose" type="button" aria-label="Close image preview">&times;</button>
    <img id="lightboxImg" src="" alt="">
  </div>

  <script src="<?= BASE_URL ?>/assets/js/app.js?v=20" defer></script>
</body>
</html>
