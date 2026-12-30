<?php
require_once __DIR__ . '/includes/init.php';

header('Content-Type: text/plain; charset=utf-8');

$base = public_base_url();
echo "User-agent: *\n";
echo "Allow: /\n\n";
echo "Disallow: /admin/\n";
echo "Disallow: /config/\n";
echo "Disallow: /database/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /enquiry.php\n\n";
echo 'Sitemap: ' . $base . "/sitemap.xml\n";
