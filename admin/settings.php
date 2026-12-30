<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$tab = $_GET['tab'] ?? 'general';
$allowedTabs = ['general', 'seo', 'google', 'homepage', 'social', 'business', 'security'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'general';
}

$settingKeys = [
    // General
    'site_name', 'tagline', 'phone', 'whatsapp', 'email', 'address',
    'opening_hours', 'about_short', 'about_full', 'currency_symbol',
    'whatsapp_default_message',
    // Social
    'facebook', 'instagram', 'youtube', 'google_maps',
    // SEO pages
    'seo_home_title', 'seo_home_description', 'seo_home_keywords',
    'seo_default_keywords', 'seo_robots_default',
    'seo_products_title', 'seo_products_description',
    'seo_about_title', 'seo_about_description',
    'seo_contact_title', 'seo_contact_description',
    'seo_geo_region', 'seo_geo_placename',
    // Google / live
    'google_site_verification', 'bing_site_verification',
    'google_analytics_id', 'google_tag_manager_id',
    'custom_head_code', 'public_base_url',
    // Homepage
    'hero_eyebrow', 'hero_text', 'ticker_items',
    'homepage_seo_heading', 'homepage_seo_text', 'keyword_cloud',
    // Business schema / NAP
    'business_street', 'business_city', 'business_state', 'business_pincode',
    'business_country', 'business_lat', 'business_lng',
    'business_price_range', 'business_opens', 'business_closes',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid security token. Please try again.');
        redirect(ADMIN_URL . '/settings.php?tab=' . urlencode($tab));
    }

    $action = $_POST['action'] ?? 'save_settings';

    if ($action === 'change_password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $admin = current_admin();
        $row = db()->prepare('SELECT * FROM admins WHERE id = ? LIMIT 1');
        $row->execute([(int) $admin['id']]);
        $dbAdmin = $row->fetch();
        if (!$dbAdmin || !password_verify($current, $dbAdmin['password'])) {
            flash('error', 'Current password is incorrect.');
        } elseif (strlen($new) < 8) {
            flash('error', 'New password must be at least 8 characters.');
        } elseif ($new !== $confirm) {
            flash('error', 'New password and confirm password do not match.');
        } else {
            db()->prepare('UPDATE admins SET password = ? WHERE id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), (int) $admin['id']]);
            flash('success', 'Password updated successfully.');
        }
        redirect(ADMIN_URL . '/settings.php?tab=security');
    }

    $pairs = [];
    foreach ($settingKeys as $key) {
        if (!array_key_exists($key, $_POST)) {
            continue;
        }
        $val = (string) ($_POST[$key] ?? '');
        if ($key === 'custom_head_code') {
            $pairs[$key] = $val; // allow script tags
        } else {
            $pairs[$key] = trim($val);
        }
    }

    // Normalize public base URL
    if (isset($pairs['public_base_url']) && $pairs['public_base_url'] !== '') {
        $pairs['public_base_url'] = rtrim(normalize_external_url($pairs['public_base_url']), '/');
    }

    save_settings($pairs);
    flash('success', 'Settings saved. Frontend will use the new values immediately.');
    redirect(ADMIN_URL . '/settings.php?tab=' . urlencode($tab));
}

$pageTitle = 'Website Settings';
$adminPage = 'settings';
require __DIR__ . '/includes/header.php';

$tabs = [
    'general' => 'General',
    'seo' => 'SEO Pages',
    'google' => 'Google / Live',
    'homepage' => 'Homepage',
    'social' => 'Social & Maps',
    'business' => 'Business NAP',
    'security' => 'Security',
];
?>

<div class="settings-help panel" style="margin-bottom:1rem;">
  <strong>No code edits needed.</strong>
  Update contact info, SEO titles, Google Analytics / Search Console, homepage text and keyword links from here.
  After going live, set <em>Public Base URL</em> and submit <a href="<?= e(url_sitemap_xml()) ?>" target="_blank">sitemap.xml</a> in Google Search Console.
</div>

<nav class="settings-tabs" aria-label="Settings sections">
  <?php foreach ($tabs as $key => $label): ?>
    <a class="settings-tab<?= $tab === $key ? ' is-active' : '' ?>" href="<?= ADMIN_URL ?>/settings.php?tab=<?= e($key) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>

<?php if ($tab === 'security'): ?>
<form class="panel" method="post">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="change_password">
  <h3 class="settings-section-title">Change Admin Password</h3>
  <div class="form-grid">
    <label>Current Password
      <input type="password" name="current_password" required autocomplete="current-password">
    </label>
    <label>New Password
      <input type="password" name="new_password" required minlength="8" autocomplete="new-password">
    </label>
    <label class="full">Confirm New Password
      <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
    </label>
    <div class="full">
      <button class="btn" type="submit">Update Password</button>
    </div>
  </div>
</form>
<?php else: ?>
<form class="panel" method="post">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save_settings">

  <?php if ($tab === 'general'): ?>
    <h3 class="settings-section-title">Business &amp; Contact</h3>
    <div class="form-grid">
      <label>Site Name
        <input type="text" name="site_name" value="<?= e(setting('site_name')) ?>">
      </label>
      <label>Tagline
        <input type="text" name="tagline" value="<?= e(setting('tagline')) ?>">
      </label>
      <label>Phone (Call button)
        <input type="text" name="phone" value="<?= e(setting('phone')) ?>">
      </label>
      <label>WhatsApp Number (country code, no +)
        <input type="text" name="whatsapp" value="<?= e(setting('whatsapp')) ?>" placeholder="919413437108">
      </label>
      <label>Email
        <input type="email" name="email" value="<?= e(setting('email')) ?>">
      </label>
      <label>Currency Symbol
        <input type="text" name="currency_symbol" value="<?= e(setting('currency_symbol')) ?>">
      </label>
      <label class="full">Address
        <textarea name="address"><?= e(setting('address')) ?></textarea>
      </label>
      <label>Opening Hours (display text)
        <input type="text" name="opening_hours" value="<?= e(setting('opening_hours')) ?>">
      </label>
      <label>Default WhatsApp Message
        <input type="text" name="whatsapp_default_message" value="<?= e(setting('whatsapp_default_message')) ?>">
      </label>
      <label class="full">About (Short) — footer &amp; fallback meta
        <textarea name="about_short"><?= e(setting('about_short')) ?></textarea>
      </label>
      <label class="full">About (Full) — About page
        <textarea name="about_full" style="min-height:180px;"><?= e(setting('about_full')) ?></textarea>
      </label>
    </div>

  <?php elseif ($tab === 'seo'): ?>
    <h3 class="settings-section-title">Homepage SEO</h3>
    <div class="form-grid">
      <label class="full">Home Title (browser tab / Google)
        <input type="text" name="seo_home_title" value="<?= e(setting('seo_home_title')) ?>" maxlength="70">
        <small class="field-hint">Aim ~50–60 characters</small>
      </label>
      <label class="full">Home Meta Description
        <textarea name="seo_home_description" maxlength="170"><?= e(setting('seo_home_description')) ?></textarea>
        <small class="field-hint">Aim ~140–160 characters</small>
      </label>
      <label class="full">Home Keywords
        <textarea name="seo_home_keywords"><?= e(setting('seo_home_keywords')) ?></textarea>
      </label>
      <label class="full">Default Keywords (other pages fallback)
        <textarea name="seo_default_keywords"><?= e(setting('seo_default_keywords')) ?></textarea>
      </label>
      <label>Default Robots
        <input type="text" name="seo_robots_default" value="<?= e(setting('seo_robots_default')) ?>">
      </label>
      <label>Geo Region
        <input type="text" name="seo_geo_region" value="<?= e(setting('seo_geo_region')) ?>" placeholder="IN-RJ">
      </label>
      <label>Geo Placename
        <input type="text" name="seo_geo_placename" value="<?= e(setting('seo_geo_placename')) ?>" placeholder="Alwar, Rajasthan">
      </label>
    </div>

    <h3 class="settings-section-title">Inner Page SEO</h3>
    <div class="form-grid">
      <label class="full">Products Page Title
        <input type="text" name="seo_products_title" value="<?= e(setting('seo_products_title')) ?>">
      </label>
      <label class="full">Products Meta Description
        <textarea name="seo_products_description"><?= e(setting('seo_products_description')) ?></textarea>
      </label>
      <label class="full">About Page Title
        <input type="text" name="seo_about_title" value="<?= e(setting('seo_about_title')) ?>">
      </label>
      <label class="full">About Meta Description
        <textarea name="seo_about_description"><?= e(setting('seo_about_description')) ?></textarea>
      </label>
      <label class="full">Contact Page Title
        <input type="text" name="seo_contact_title" value="<?= e(setting('seo_contact_title')) ?>">
      </label>
      <label class="full">Contact Meta Description
        <textarea name="seo_contact_description"><?= e(setting('seo_contact_description')) ?></textarea>
      </label>
    </div>
    <p class="field-hint">Product &amp; category SEO titles/descriptions are edited on each Product / Category edit screen.</p>

  <?php elseif ($tab === 'google'): ?>
    <h3 class="settings-section-title">Go Live on Google</h3>
    <div class="go-live-checklist">
      <ol>
        <li>Set <strong>Public Base URL</strong> to your live domain (https://shuklamarbleart.com)</li>
        <li>Add <strong>Google Search Console</strong> verification code</li>
        <li>Add <strong>Google Analytics (GA4)</strong> Measurement ID if needed</li>
        <li>Open live site → submit <code>/sitemap.xml</code> in Search Console</li>
        <li>Request indexing for Home + top category pages</li>
      </ol>
      <p>
        Live sitemap preview:
        <a href="<?= e(rtrim(setting('public_base_url', BASE_URL), '/') . '/sitemap.xml') ?>" target="_blank" rel="noopener">
          <?= e(rtrim(setting('public_base_url', BASE_URL), '/') . '/sitemap.xml') ?>
        </a>
      </p>
    </div>
    <div class="form-grid">
      <label class="full">Public Base URL (live domain, no trailing slash)
        <input type="url" name="public_base_url" value="<?= e(setting('public_base_url')) ?>" placeholder="https://shuklamarbleart.com">
        <small class="field-hint">Used in robots.txt Sitemap line for Google</small>
      </label>
      <label>Google Search Console Verification
        <input type="text" name="google_site_verification" value="<?= e(setting('google_site_verification')) ?>" placeholder="meta content value only">
        <small class="field-hint">Paste only the content= value, not the full tag</small>
      </label>
      <label>Bing Webmaster Verification
        <input type="text" name="bing_site_verification" value="<?= e(setting('bing_site_verification')) ?>" placeholder="meta content value only">
      </label>
      <label>Google Analytics GA4 ID
        <input type="text" name="google_analytics_id" value="<?= e(setting('google_analytics_id')) ?>" placeholder="G-XXXXXXXXXX">
      </label>
      <label>Google Tag Manager ID
        <input type="text" name="google_tag_manager_id" value="<?= e(setting('google_tag_manager_id')) ?>" placeholder="GTM-XXXXXXX">
      </label>
      <label class="full">Custom Head Code (optional extra scripts / pixels)
        <textarea name="custom_head_code" style="min-height:140px;font-family:ui-monospace,monospace;font-size:.85rem;"><?= e(setting('custom_head_code')) ?></textarea>
        <small class="field-hint">Added inside &lt;head&gt;. Use only trusted code.</small>
      </label>
    </div>

  <?php elseif ($tab === 'homepage'): ?>
    <h3 class="settings-section-title">Hero &amp; Ticker</h3>
    <div class="form-grid">
      <label class="full">Hero Eyebrow
        <input type="text" name="hero_eyebrow" value="<?= e(setting('hero_eyebrow')) ?>">
      </label>
      <label class="full">Hero Supporting Text
        <textarea name="hero_text"><?= e(setting('hero_text')) ?></textarea>
      </label>
      <label class="full">Top Ticker Items (one per line)
        <textarea name="ticker_items" style="min-height:160px;"><?= e(setting('ticker_items')) ?></textarea>
      </label>
    </div>
    <h3 class="settings-section-title">Homepage SEO Content</h3>
    <div class="form-grid">
      <label class="full">SEO Block Heading
        <input type="text" name="homepage_seo_heading" value="<?= e(setting('homepage_seo_heading')) ?>">
      </label>
      <label class="full">SEO Block Text (paragraphs separated by blank line)
        <textarea name="homepage_seo_text" style="min-height:180px;"><?= e(setting('homepage_seo_text')) ?></textarea>
      </label>
      <label class="full">Popular Keyword Cloud
        <textarea name="keyword_cloud" style="min-height:220px;font-family:ui-monospace,monospace;font-size:.85rem;"><?= e(setting('keyword_cloud')) ?></textarea>
        <small class="field-hint">
          One per line: <code>Label|/path</code> e.g. <code>Ganesh Marble Statue|/category/ganesh-ji</code><br>
          Or just <code>Keyword</code> (links to search). Paths: /products, /contact, /category/slug, /murti/slug
        </small>
      </label>
    </div>

  <?php elseif ($tab === 'social'): ?>
    <h3 class="settings-section-title">Social &amp; Maps</h3>
    <div class="form-grid">
      <label class="full">Google Maps URL
        <input type="url" name="google_maps" value="<?= e(setting('google_maps')) ?>" placeholder="https://maps.google.com/...">
      </label>
      <label>Facebook URL
        <input type="url" name="facebook" value="<?= e(setting('facebook')) ?>" placeholder="https://facebook.com/yourpage">
      </label>
      <label>Instagram URL
        <input type="url" name="instagram" value="<?= e(setting('instagram')) ?>" placeholder="https://instagram.com/yourpage">
      </label>
      <label class="full">YouTube URL
        <input type="url" name="youtube" value="<?= e(setting('youtube')) ?>" placeholder="https://youtube.com/@yourchannel">
      </label>
    </div>
    <p class="field-hint">Empty social URLs are hidden automatically on the website footer.</p>

  <?php elseif ($tab === 'business'): ?>
    <h3 class="settings-section-title">LocalBusiness Schema (Google Maps / Knowledge)</h3>
    <div class="form-grid">
      <label class="full">Street Address
        <input type="text" name="business_street" value="<?= e(setting('business_street')) ?>">
      </label>
      <label>City
        <input type="text" name="business_city" value="<?= e(setting('business_city')) ?>">
      </label>
      <label>State
        <input type="text" name="business_state" value="<?= e(setting('business_state')) ?>">
      </label>
      <label>Pincode
        <input type="text" name="business_pincode" value="<?= e(setting('business_pincode')) ?>">
      </label>
      <label>Country Code
        <input type="text" name="business_country" value="<?= e(setting('business_country')) ?>" placeholder="IN">
      </label>
      <label>Latitude
        <input type="text" name="business_lat" value="<?= e(setting('business_lat')) ?>">
      </label>
      <label>Longitude
        <input type="text" name="business_lng" value="<?= e(setting('business_lng')) ?>">
      </label>
      <label>Price Range
        <input type="text" name="business_price_range" value="<?= e(setting('business_price_range')) ?>" placeholder="₹₹₹">
      </label>
      <label>Opens (24h)
        <input type="text" name="business_opens" value="<?= e(setting('business_opens')) ?>" placeholder="09:00">
      </label>
      <label>Closes (24h)
        <input type="text" name="business_closes" value="<?= e(setting('business_closes')) ?>" placeholder="18:00">
      </label>
    </div>
  <?php endif; ?>

  <div class="settings-actions">
    <button class="btn" type="submit">Save <?= e($tabs[$tab] ?? 'Settings') ?></button>
    <a class="btn btn-secondary" href="<?= BASE_URL ?>/" target="_blank">Preview Website</a>
  </div>
</form>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
