<?php
$siteName = setting('site_name', APP_NAME);
$tagline = setting('tagline', '');
$pageTitle = $pageTitle ?? $siteName;
$metaDescription = $metaDescription ?? setting('about_short', $tagline);
$metaKeywords = $metaKeywords ?? setting('seo_default_keywords', 'marble statue, marble murti, Shukla Marble Art Alwar');
if (!isset($canonicalUrl)) {
    $reqPath = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    $canonicalUrl = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http')
        . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $reqPath;
}
$ogImage = $ogImage ?? (BASE_URL . '/assets/img/hero-statue.jpg');
$categoryTree = get_category_tree();
$isHome = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php';
$phone = setting('phone', '+91-9413437108');
$gaId = trim((string) setting('google_analytics_id', ''));
$gtmId = trim((string) setting('google_tag_manager_id', ''));
$gsc = trim((string) setting('google_site_verification', ''));
$bing = trim((string) setting('bing_site_verification', ''));
$customHead = (string) setting('custom_head_code', '');
$waDefault = setting('whatsapp_default_message', 'Namaste! I want to enquire about marble statues.');
$logoUrl = BASE_URL . '/assets/img/logo-header.jpg';
$faviconUrl = BASE_URL . '/assets/img/favicon.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#191411">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="keywords" content="<?= e($metaKeywords) ?>">
  <meta name="robots" content="<?= e($metaRobots ?? setting('seo_robots_default', 'index, follow, max-image-preview:large')) ?>">
  <meta name="author" content="<?= e($siteName) ?>">
  <meta name="geo.region" content="<?= e(setting('seo_geo_region', 'IN-RJ')) ?>">
  <meta name="geo.placename" content="<?= e(setting('seo_geo_placename', 'Alwar, Rajasthan')) ?>">
  <meta name="format-detection" content="telephone=yes">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">
  <?php if ($gsc !== ''): ?>
  <meta name="google-site-verification" content="<?= e($gsc) ?>">
  <?php endif; ?>
  <?php if ($bing !== ''): ?>
  <meta name="msvalidate.01" content="<?= e($bing) ?>">
  <?php endif; ?>

  <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($metaDescription) ?>">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:locale" content="en_IN">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e($metaDescription) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <link rel="icon" type="image/png" href="<?= e($faviconUrl) ?>">
  <link rel="apple-touch-icon" href="<?= e($faviconUrl) ?>">
  <?php if ($isHome): ?>
  <link rel="preload" as="image" href="<?= e(BASE_URL . '/assets/img/hero-statue.jpg') ?>" fetchpriority="high">
  <?php endif; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=30">

  <?php if ($gtmId !== ''): ?>
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= e($gtmId) ?>');</script>
  <?php endif; ?>
  <?php if ($gaId !== ''): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($gaId) ?>"></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($gaId) ?>');</script>
  <?php endif; ?>
  <?php if (trim($customHead) !== ''): ?>
  <?= $customHead ?>
  <?php endif; ?>

  <?php
  $sameAs = array_values(array_filter([
      normalize_external_url((string) setting('facebook', '')),
      normalize_external_url((string) setting('instagram', '')),
      normalize_external_url((string) setting('youtube', '')),
      maps_link(),
  ]));
  ?>
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'LocalBusiness',
      'name' => $siteName,
      'image' => $ogImage,
      'logo' => $logoUrl,
      'url' => url_home(),
      'telephone' => $phone,
      'email' => setting('email', 'info@shuklamarbleart.com'),
      'priceRange' => setting('business_price_range', '₹15,000 - ₹85,000+'),
      'hasMap' => maps_link(),
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => setting('business_street', setting('address')),
          'addressLocality' => setting('business_city', 'Alwar'),
          'addressRegion' => setting('business_state', 'Rajasthan'),
          'postalCode' => setting('business_pincode', '301026'),
          'addressCountry' => setting('business_country', 'IN'),
      ],
      'geo' => [
          '@type' => 'GeoCoordinates',
          'latitude' => (float) setting('business_lat', '27.577764'),
          'longitude' => (float) setting('business_lng', '76.80349'),
      ],
      'openingHoursSpecification' => [
          '@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
          'opens' => setting('business_opens', '09:00'),
          'closes' => setting('business_closes', '18:00'),
      ],
      'areaServed' => [
          '@type' => 'Country',
          'name' => 'India',
      ],
      'description' => $metaDescription,
      'sameAs' => $sameAs,
      'contactPoint' => [
          '@type' => 'ContactPoint',
          'telephone' => $phone,
          'contactType' => 'sales',
          'areaServed' => 'IN',
          'availableLanguage' => ['en', 'hi'],
      ],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
  </script>
  <?php if (!empty($productSchema)): ?>
  <script type="application/ld+json">
  <?= json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
  </script>
  <?php endif; ?>
  <?php if (!empty($extraSchemas) && is_array($extraSchemas)): ?>
    <?php foreach ($extraSchemas as $schemaBlock): ?>
  <script type="application/ld+json">
  <?= json_encode($schemaBlock, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
  </script>
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body class="<?= $isHome ? 'is-home' : '' ?>">
  <a class="skip-link" href="#main-content">Skip to main content</a>
  <?php if ($gtmId !== ''): ?>
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= e($gtmId) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <?php endif; ?>

  <div class="site-top">
    <div class="offer-ticker" aria-label="Workshop highlights">
      <div class="offer-ticker__track">
        <?php
        $tickerItems = setting_lines('ticker_items');
        if (!$tickerItems) {
            $tickerItems = [
                'Direct Makrana Marble Murti Manufacturer — Alwar, Rajasthan',
                'Instant Price & Photos on WhatsApp',
                'Safe Wooden Box Pan-India Delivery',
                'Custom Temple & Personalised Statues Made to Order',
                'Call Workshop: ' . $phone,
            ];
        }
        $loop = array_merge($tickerItems, $tickerItems);
        foreach ($loop as $item):
        ?>
          <span><i></i><?= e($item) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <header class="site-header" id="siteHeader">
      <div class="container header-shell">
        <div class="header-main">
          <a class="brand" href="<?= e(url_home()) ?>" aria-label="<?= e($siteName) ?> Home">
            <img class="brand__logo" src="<?= e($logoUrl) ?>" alt="<?= e($siteName) ?> - Expert in Marble Murti &amp; Statue Making, Alwar" width="640" height="213" decoding="sync">
          </a>

          <nav class="main-nav" id="mainNav" aria-label="Primary Navigation">
            <a class="<?= active_page('index.php') ?>" href="<?= e(url_home()) ?>">Home</a>
            <div class="nav-dropdown" id="collectionDropdown">
              <a class="<?= in_array(basename($_SERVER['SCRIPT_NAME'] ?? ''), ['category.php','products.php','product.php'], true) ? 'is-active' : '' ?>" href="<?= e(url_products()) ?>" aria-haspopup="true">
                Collection
                <svg class="nav-dropdown__chev" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
              </a>
              <div class="nav-dropdown__menu">
                <div class="nav-dropdown__panel">
                  <a href="<?= e(url_products()) ?>">All Marble Statues</a>
                  <?php foreach ($categoryTree as $cat): ?>
                    <a href="<?= e(url_category($cat['slug'])) ?>"><?= e($cat['name']) ?></a>
                    <?php foreach ($cat['children'] as $child): ?>
                      <a class="is-child" href="<?= e(url_category($child['slug'])) ?>"><?= e($child['name']) ?></a>
                    <?php endforeach; ?>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <a href="<?= e(url_category('ganesh-ji')) ?>">Ganesh</a>
            <a href="<?= e(url_category('hanuman-ji')) ?>">Hanuman</a>
            <a href="<?= e(url_category('durga-mata')) ?>">Durga</a>
            <a class="<?= active_page('about.php') ?>" href="<?= e(url_about()) ?>">About</a>
            <a class="<?= active_page('contact.php') ?>" href="<?= e(url_contact()) ?>">Contact</a>
            <div class="mobile-nav-search">
              <form action="<?= e(url_search()) ?>" method="get" role="search" style="display:flex;gap:0.45rem;">
                <input type="search" name="q" placeholder="Search Ganesh, Hanuman, Durga..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search marble statues">
                <button class="btn btn-primary btn-sm" type="submit">Go</button>
              </form>
            </div>
          </nav>

          <div class="header__cta">
            <form class="nav-search" action="<?= e(url_search()) ?>" method="get" role="search">
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
              <input type="search" name="q" placeholder="Search murti..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search marble statues">
            </form>
            <button class="mobile-search-trigger" id="mobileSearchToggle" type="button" aria-label="Search marble statues" aria-expanded="false">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            </button>
            <a class="header-call" href="<?= e(call_link()) ?>" aria-label="Call <?= e($phone) ?>">
              <span class="header-call__icon">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
              </span>
              <span class="header-call__text">
                <small>Direct Call</small>
                <strong><?= e($phone) ?></strong>
              </span>
            </a>
            <a class="btn btn-whatsapp header-wa" href="<?= e(whatsapp_link($waDefault)) ?>" target="_blank" rel="noopener">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
              WhatsApp
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" type="button">
              <span></span><span></span><span></span>
            </button>
          </div>
        </div>
      </div>

      <div class="mobile-search-bar" id="mobileSearchBar">
        <div class="container">
          <form action="<?= e(url_search()) ?>" method="get" role="search">
            <input type="search" name="q" placeholder="Search Ganesh, Hanuman, Durga, Ram Darbar..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search marble statues">
            <button class="btn btn-primary" type="submit">Search</button>
          </form>
        </div>
      </div>
    </header>
  </div>

  <main id="main-content">
