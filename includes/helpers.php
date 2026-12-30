<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function redirect_permanent(string $url): void
{
    header('Location: ' . $url, true, 301);
    exit;
}

/** Absolute site URL for a path (no trailing slash on BASE_URL). */
function site_path(string $path = ''): string
{
    $path = ltrim($path, '/');
    return $path === '' ? (rtrim(BASE_URL, '/') . '/') : (rtrim(BASE_URL, '/') . '/' . $path);
}

function url_home(): string
{
    return rtrim(BASE_URL, '/') . '/';
}

function url_products(?string $sort = null): string
{
    $url = site_path('products');
    if ($sort !== null && $sort !== '' && $sort !== 'latest') {
        $url .= '?sort=' . rawurlencode($sort);
    }
    return $url;
}

function url_category(string $slug): string
{
    return site_path('category/' . rawurlencode(trim($slug, '/')));
}

function url_product(string $slug): string
{
    return site_path('murti/' . rawurlencode(trim($slug, '/')));
}

function url_about(): string
{
    return site_path('about');
}

function url_contact(): string
{
    return site_path('contact');
}

function url_search(string $q = ''): string
{
    $url = site_path('search');
    if (trim($q) !== '') {
        $url .= '?q=' . rawurlencode($q);
    }
    return $url;
}

function url_sitemap_xml(): string
{
    return site_path('sitemap.xml');
}

function url_sitemap_html(): string
{
    return site_path('site-map');
}

/**
 * 301 old *.php URLs to pretty equivalents so Google consolidates ranking signals.
 */
function enforce_pretty_url(string $prettyUrl): void
{
    $path = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
    if (!preg_match('#\.php$#i', $path)) {
        return;
    }

    $qs = $_GET;
    unset($qs['slug']);
    if ($qs) {
        $prettyUrl .= (str_contains($prettyUrl, '?') ? '&' : '?') . http_build_query($qs);
    }
    redirect_permanent($prettyUrl);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item';
}

function money($amount): string
{
    $symbol = setting('currency_symbol', '₹');
    return $symbol . number_format((float) $amount, 0);
}

function setting(string $key, $default = '')
{
    static $cache = null;
    if (!empty($GLOBALS['__settings_cache_bust'])) {
        $cache = null;
        unset($GLOBALS['__settings_cache_bust']);
    }
    if ($cache === null) {
        $cache = load_settings_cache();
    }
    return $cache[$key] ?? $default;
}

function load_settings_cache(): array
{
    $cache = [];
    try {
        $rows = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        foreach ($rows as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Throwable $e) {
        $cache = [];
    }
    return $cache;
}

function clear_settings_cache(): void
{
    // Force next setting() call to reload by resetting via a no-op re-bind pattern:
    // PHP static inside setting() can't be cleared from outside, so use a request flag.
    $GLOBALS['__settings_cache_bust'] = true;
}

/**
 * Save many settings at once.
 * @param array<string,string> $pairs
 */
function save_settings(array $pairs): void
{
    $stmt = db()->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    foreach ($pairs as $key => $value) {
        $stmt->execute([(string) $key, (string) $value]);
    }
    clear_settings_cache();
}

function setting_lines(string $key, string $default = ''): array
{
    $text = (string) setting($key, $default);
    $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
    return array_values(array_filter(array_map('trim', $lines), static fn(string $line): bool => $line !== ''));
}

function site_url_from_path(string $path): string
{
    $path = trim($path);
    if ($path === '' || $path === '/') {
        return url_home();
    }
    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
        return normalize_external_url($path);
    }
    return site_path(ltrim($path, '/'));
}

/**
 * Parse admin keyword cloud lines: Label|/path or Label
 * @return array<int, array{label:string,url:string}>
 */
function parse_link_cloud(?string $raw = null): array
{
    $raw = $raw ?? (string) setting('keyword_cloud', '');
    $items = [];
    foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (str_contains($line, '|')) {
            [$label, $path] = array_map('trim', explode('|', $line, 2));
        } else {
            $label = $line;
            $path = 'search?q=' . rawurlencode($line);
        }
        if ($label === '') {
            continue;
        }
        $items[] = [
            'label' => $label,
            'url' => site_url_from_path($path),
        ];
    }
    return $items;
}

function public_base_url(): string
{
    $custom = rtrim(trim((string) setting('public_base_url', '')), '/');
    return $custom !== '' ? $custom : rtrim(BASE_URL, '/');
}

function product_image(?string $image): string
{
    if ($image && file_exists(UPLOAD_PATH . '/products/' . $image)) {
        return UPLOAD_URL . '/products/' . $image;
    }
    return BASE_URL . '/assets/img/placeholder.svg';
}

function whatsapp_link(string $message = ''): string
{
    $number = preg_replace('/\D+/', '', setting('whatsapp', '919413437108'));
    $url = 'https://wa.me/' . $number;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

function call_link(): string
{
    $phone = preg_replace('/\D+/', '', setting('phone', '+919413437108'));
    return 'tel:+' . $phone;
}

function email_link(?string $email = null): string
{
    $email = trim((string) ($email ?? setting('email', 'info@shuklamarbleart.com')));
    return $email !== '' ? ('mailto:' . $email) : '#';
}

function maps_link(): string
{
    $custom = trim((string) setting('google_maps', ''));
    if ($custom !== '') {
        return normalize_external_url($custom);
    }
    $address = trim((string) setting('address', 'Ramgarh, Alwar, Rajasthan 301026'));
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
}

function normalize_external_url(string $url): string
{
    $url = trim($url);
    if ($url === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $url) || str_starts_with($url, 'mailto:') || str_starts_with($url, 'tel:')) {
        if (str_starts_with($url, '//')) {
            return 'https:' . $url;
        }
        return $url;
    }
    return 'https://' . ltrim($url, '/');
}

/**
 * Only returns social/connect links that actually work (non-empty destinations).
 * @return array<int, array{label:string,url:string,icon:string}>
 */
function footer_social_links(): array
{
    $links = [
        [
            'label' => 'WhatsApp',
            'url' => whatsapp_link('Namaste! I found Shukla Marble Art online and want to enquire about marble statues.'),
            'icon' => 'whatsapp',
        ],
        [
            'label' => 'Call',
            'url' => call_link(),
            'icon' => 'call',
        ],
        [
            'label' => 'Email',
            'url' => email_link(),
            'icon' => 'email',
        ],
        [
            'label' => 'Google Maps',
            'url' => maps_link(),
            'icon' => 'maps',
        ],
    ];

    $optional = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'youtube' => 'YouTube',
    ];
    foreach ($optional as $key => $label) {
        $url = normalize_external_url((string) setting($key, ''));
        if ($url !== '') {
            $links[] = [
                'label' => $label,
                'url' => $url,
                'icon' => $key,
            ];
        }
    }

    return array_values(array_filter($links, static fn(array $item): bool => $item['url'] !== '' && $item['url'] !== '#'));
}

function buy_whatsapp_message(array $product): string
{
    $lines = [
        'Namaste! I want to buy this marble statue:',
        '',
        'Product: ' . $product['name'],
        'Price: ' . money($product['sale_price'] ?: $product['price']),
        'Link: ' . url_product((string) $product['slug']),
        '',
        'Please share availability and delivery details.',
    ];
    return implode("\n", $lines);
}

function enquiry_whatsapp_message(array $data): string
{
    $lines = [
        'New Product Enquiry - Shukla Marble Art',
        '',
        'Name: ' . ($data['name'] ?? ''),
        'Phone: ' . ($data['phone'] ?? ''),
        'Email: ' . ($data['email'] ?? '-'),
        'City: ' . ($data['city'] ?? '-'),
        'Product: ' . ($data['product_name'] ?? '-'),
        'Price: ' . (isset($data['product_price']) ? money($data['product_price']) : '-'),
        'Message: ' . ($data['message'] ?? '-'),
    ];
    return implode("\n", $lines);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string) $token);
}

function get_categories(bool $onlyParents = false): array
{
    if ($onlyParents) {
        $stmt = db()->query('SELECT * FROM categories WHERE parent_id IS NULL AND status = 1 ORDER BY sort_order, name');
    } else {
        $stmt = db()->query('SELECT * FROM categories WHERE status = 1 ORDER BY sort_order, name');
    }
    return $stmt->fetchAll();
}

function get_category_tree(): array
{
    $all = get_categories();
    $tree = [];
    $children = [];
    foreach ($all as $cat) {
        if ($cat['parent_id']) {
            $children[$cat['parent_id']][] = $cat;
        } else {
            $tree[$cat['id']] = $cat;
            $tree[$cat['id']]['children'] = [];
        }
    }
    foreach ($children as $parentId => $kids) {
        if (isset($tree[$parentId])) {
            $tree[$parentId]['children'] = $kids;
        }
    }
    return array_values($tree);
}

function category_product_count(int $categoryId): int
{
    $ids = [$categoryId];
    $stmt = db()->prepare('SELECT id FROM categories WHERE parent_id = ? AND status = 1');
    $stmt->execute([$categoryId]);
    foreach ($stmt->fetchAll() as $row) {
        $ids[] = (int) $row['id'];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $q = db()->prepare("SELECT COUNT(*) FROM products WHERE status = 1 AND category_id IN ($placeholders)");
    $q->execute($ids);
    return (int) $q->fetchColumn();
}

function active_page(string $name): string
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return $script === $name ? 'is-active' : '';
}
