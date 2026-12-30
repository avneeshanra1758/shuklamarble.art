<?php

/**
 * On-page SEO helpers for unique product/category content.
 */

function seo_infer_size(string $name): string
{
    if (preg_match('/(\d+(?:\.\d+)?)\s*(?:ft|feet|fit)\b/i', $name, $m)) {
        return $m[1] . ' Ft';
    }
    if (preg_match('/(\d+)\s*(?:inch|inches)\b/i', $name, $m)) {
        return $m[1] . ' Inch';
    }
    return '';
}

function seo_category_keywords(string $categoryName, string $categorySlug = ''): array
{
    $map = [
        'bhairav-ji' => ['Kaal Bhairav marble murti', 'Black Bhairav statue', 'Bhairav Ji marble idol', 'Kal Bhairav moorti Alwar'],
        'durga-mata' => ['Durga Mata marble statue', 'Sherawali Mata murti', 'Goddess Durga marble idol', 'Maa Durga moorti'],
        'ganesh-ji' => ['Ganesh marble statue', 'Lord Ganesha murti', 'Ganpati marble idol', 'Sitting Ganesh statue'],
        'hanuman-ji' => ['Hanuman Ji marble murti', 'Panchmukhi Hanuman statue', 'Lord Hanuman marble idol', 'Standing Hanuman murti'],
        'khatu-shyam-ji' => ['Khatu Shyam marble bust', 'Khatu Shyam Ji murti', 'Shyam Baba marble statue'],
        'krishna-bhagvan' => ['Krishna marble statue', 'Shri Krishna murti', 'Radha Krishna marble idol', 'Bhagwan Krishna statue'],
        'mata-lakshmi' => ['Lakshmi marble statue', 'Goddess Lakshmi murti', 'Maa Lakshmi marble idol'],
        'saraswati-mata' => ['Saraswati marble murti', 'Maa Saraswati idol', 'Goddess Saraswati statue'],
        'ram-darbar' => ['Ram Darbar marble murti', 'Ram Sita Lakshman Hanuman statue', 'Ram Darbar moorti'],
        'shiv-parvati' => ['Shiv Parvati marble statue', 'Shiv Parivar murti', 'Shiva Parvati marble idol'],
        'vishnu-ji' => ['Vishnu Ji marble statue', 'Lord Vishnu murti', 'Vishnu marble idol'],
        'personalised-statues' => ['personalised marble statue', 'custom marble portrait', 'custom marble murti'],
        'leader-statues' => ['leader marble statue', 'Ambedkar marble murti', 'political leader statue'],
        'home-decor' => ['marble home decor statue', 'cow calf marble statue', 'decorative marble murti'],
        'spiritual-gurus' => ['spiritual guru marble statue', 'Sant marble murti', 'guru marble idol'],
        'hindu-god-statue' => ['Hindu god marble statue', 'devta marble murti', 'god goddess marble idol'],
    ];

    if (isset($map[$categorySlug])) {
        return $map[$categorySlug];
    }

    $label = trim($categoryName) !== '' ? $categoryName : 'Marble';
    return [
        $label . ' marble murti',
        $label . ' marble statue',
        'buy ' . $label . ' murti online',
        $label . ' moorti Alwar',
    ];
}

function seo_clean_text(?string $text): string
{
    $text = html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
    $text = trim($text);
    $text = rtrim($text, ".…");
    return $text;
}

function seo_is_thin(?string $text): bool
{
    $text = seo_clean_text($text);
    return $text === '' || mb_strlen($text) < 120 || str_ends_with($text, '..');
}

/**
 * @param array $product Must include name, and ideally category_name, category_slug, material, height, price/sale_price, short_desc, description
 * @return array{
 *   title:string,
 *   description:string,
 *   keywords:string,
 *   h1:string,
 *   intro:string,
 *   body:string,
 *   bullets:array<int,string>,
 *   faqs:array<int,array{q:string,a:string}>,
 *   alt:string,
 *   size:string,
 *   material:string,
 *   category_label:string,
 *   keyword_chips:array<int,array{label:string,url:string}>
 * }
 */
function build_product_seo(array $product): array
{
    $name = trim((string) ($product['name'] ?? 'Marble Statue'));
    $category = trim((string) ($product['category_name'] ?? 'Marble Statue'));
    $categorySlug = trim((string) ($product['category_slug'] ?? ''));
    $material = trim((string) ($product['material'] ?? '')) ?: 'Makrana White Marble';
    $height = trim((string) ($product['height'] ?? '')) ?: seo_infer_size($name);
    $price = (float) (($product['sale_price'] ?? null) ?: ($product['price'] ?? 0));
    $phone = setting('phone', '+91-9413437108');
    $site = setting('site_name', 'Shukla Marble Art');
    $shortExisting = seo_clean_text($product['short_desc'] ?? '');
    $fullExisting = seo_clean_text($product['description'] ?? '');
    $keywords = seo_category_keywords($category, $categorySlug);
    $primaryKw = $keywords[0] ?? ($category . ' marble murti');

    $sizeBit = $height !== '' ? $height . ' ' : '';
    $h1 = $name;
    $customTitle = trim((string) ($product['meta_title'] ?? ''));
    $customDesc = trim((string) ($product['meta_description'] ?? ''));

    if ($customTitle !== '') {
        $title = $customTitle;
    } else {
        $title = $name . ' | Buy ' . $primaryKw . ' Online | ' . $site;
        if (mb_strlen($title) > 70) {
            $title = $name . ' | Marble Murti Alwar';
        }
        if (mb_strlen($title) > 70) {
            $title = mb_substr($name, 0, 48) . '… | Marble Murti';
        }
    }

    if ($customDesc !== '') {
        $metaDesc = $customDesc;
    } else {
        $metaDesc = 'Buy ' . $name . ' online from ' . $site . ', Alwar. Handcrafted ' . strtolower($material) . ' ' . strtolower($category) . ' murti'
            . ($height !== '' ? ' (' . $height . ')' : '')
            . ($price > 0 ? ' starting at ' . money($price) : '')
            . '. Order on WhatsApp or call ' . $phone . '.';
        if (mb_strlen($metaDesc) > 165) {
            $metaDesc = mb_substr($metaDesc, 0, 162) . '...';
        }
    }

    $kwList = array_unique(array_filter([
        $name,
        $primaryKw,
        'buy ' . strtolower($category) . ' marble statue online',
        $category . ' marble murti Alwar',
        'Makrana marble statue',
        'marble murti manufacturer Rajasthan',
        'white marble idol',
        $site,
    ]));

    $generatedIntro = 'This ' . $sizeBit . strtolower($category) . ' marble murti is handcrafted by ' . $site . ' in Ramgarh, Alwar (Rajasthan). '
        . 'Carved in ' . strtolower($material) . ', it is ideal for temples, home mandirs and spiritual gifting. '
        . 'Customers searching for ' . $primaryKw . ' can buy this piece directly via WhatsApp with factory pricing.';

    $generatedBody = 'At our Alwar workshop we specialise in authentic Makrana marble craftsmanship. '
        . 'The ' . $name . ' is finished with traditional detailing so the murti looks premium in both temple and home settings. '
        . 'If you want a matching size, colour accent, or custom base, share a photo on WhatsApp and our artisans will guide you. '
        . 'We supply ' . strtolower($category) . ' marble statues across India with careful packaging and clear delivery guidance. '
        . 'Popular related searches include ' . implode(', ', array_slice($keywords, 0, 3)) . '.';

    // Prefer short unique copy; avoid dumping auto-enriched full description into the lead paragraph.
    $isAutoEnriched = str_contains($fullExisting, 'At our Alwar workshop we specialise')
        || str_contains($fullExisting, 'handcrafted by ' . $site . ' in Ramgarh');

    if (!$isAutoEnriched && !seo_is_thin($shortExisting) && !str_ends_with($shortExisting, '...')) {
        $intro = rtrim($shortExisting, '.') . '.';
    } elseif (!$isAutoEnriched && !seo_is_thin($fullExisting) && mb_strlen($fullExisting) <= 320) {
        $intro = rtrim($fullExisting, '.') . '.';
    } else {
        $intro = $generatedIntro;
    }

    $body = $generatedBody;

    $bullets = array_values(array_filter([
        'Handcrafted by marble murti manufacturers in Alwar, Rajasthan',
        $material . ' carving with traditional finish',
        $height !== '' ? ('Approx. height / size: ' . $height) : 'Custom sizes available on request',
        $price > 0 ? ('Listed price: ' . money($price) . ' (confirm final quote on WhatsApp)') : 'Ask for latest WhatsApp price',
        'Suitable for temple installation, home mandir and gifting',
        'Direct order on call / WhatsApp — no complicated checkout',
    ]));

    $faqs = [
        [
            'q' => 'How can I buy ' . $name . ' online?',
            'a' => 'Click Buy on WhatsApp or call ' . $phone . '. Share your city and preferred size. ' . $site . ' will confirm price, packaging and delivery.',
        ],
        [
            'q' => 'Is this a genuine Makrana / white marble murti?',
            'a' => 'Yes. This ' . strtolower($category) . ' statue is crafted in ' . strtolower($material) . ' by our Ramgarh, Alwar workshop using traditional sculpting methods.',
        ],
        [
            'q' => 'Do you customise size or finish for ' . $category . ' marble statues?',
            'a' => 'Yes. Share reference photos for custom height, painting or posture. We craft personalised and temple-size marble murtis on order.',
        ],
        [
            'q' => 'Where do you deliver marble murtis from Alwar?',
            'a' => 'We guide pan-India delivery packing from Alwar, Rajasthan. Exact transit time depends on size and destination city.',
        ],
    ];

    $chips = [];
    if ($categorySlug !== '') {
        $chips[] = [
            'label' => 'Buy ' . $category . ' Marble Murti',
            'url' => url_category($categorySlug),
        ];
    }
    foreach (array_slice($keywords, 0, 3) as $kw) {
        $chips[] = [
            'label' => $kw,
            'url' => url_search($kw),
        ];
    }
    $chips[] = [
        'label' => 'Marble Murti Manufacturer Alwar',
        'url' => url_contact(),
    ];
    $chips[] = [
        'label' => 'Buy Marble Statue Online',
        'url' => url_products(),
    ];

    return [
        'title' => $title,
        'description' => $metaDesc,
        'keywords' => implode(', ', $kwList),
        'h1' => $h1,
        'intro' => $intro,
        'body' => $body,
        'bullets' => $bullets,
        'faqs' => $faqs,
        'alt' => $name . ' - ' . $primaryKw . ' by ' . $site . ' Alwar',
        'size' => $height,
        'material' => $material,
        'category_label' => $category,
        'keyword_chips' => $chips,
    ];
}

/**
 * @return array{title:string,description:string,keywords:string,intro:string,body:string,faqs:array<int,array{q:string,a:string}>}
 */
function build_category_seo(array $category, int $productCount = 0): array
{
    $name = trim((string) ($category['name'] ?? 'Marble Statues'));
    $slug = trim((string) ($category['slug'] ?? ''));
    $site = setting('site_name', 'Shukla Marble Art');
    $phone = setting('phone', '+91-9413437108');
    $keywords = seo_category_keywords($name, $slug);
    $primary = $keywords[0] ?? ($name . ' marble murti');

    $customTitle = trim((string) ($category['meta_title'] ?? ''));
    $customDesc = trim((string) ($category['meta_description'] ?? ''));
    $customBody = trim((string) ($category['description'] ?? ''));

    if ($customTitle !== '') {
        $title = $customTitle;
    } else {
        $title = 'Buy ' . $name . ' Marble Murti Online | ' . $primary . ' | ' . $site;
        if (mb_strlen($title) > 70) {
            $title = 'Buy ' . $name . ' Marble Murti Online | ' . $site . ' Alwar';
        }
    }

    if ($customDesc !== '') {
        $description = $customDesc;
    } else {
        $description = 'Explore ' . max(0, $productCount) . '+ ' . $name . ' marble statues & murtis from ' . $site . ', Alwar. '
            . 'Handcrafted Makrana marble. Buy ' . strtolower($name) . ' murti online via WhatsApp or call ' . $phone . '.';
    }

    $intro = 'Looking to buy ' . $primary . '? Browse our ' . $name . ' collection crafted in Ramgarh, Alwar. '
        . 'Each murti is suitable for temples, homes and custom commissions across India.';

    $body = $customBody !== ''
        ? $customBody
        : ($site . ' is a trusted marble murti manufacturer in Rajasthan specialising in ' . implode(', ', array_slice($keywords, 0, 3)) . '. '
            . 'Compare designs, ask size options and get factory pricing directly on WhatsApp. '
            . 'We also accept custom orders if you need a different height or finish.');

    $faqs = [
        [
            'q' => 'How do I order a ' . $name . ' marble murti?',
            'a' => 'Open any product, tap Buy on WhatsApp, or call ' . $phone . '. Share city and size preference for a quick quote.',
        ],
        [
            'q' => 'Are these Makrana marble statues?',
            'a' => 'Yes. Our workshop focuses on Makrana / white marble craftsmanship for temple and home idols.',
        ],
        [
            'q' => 'Can I get a custom ' . $name . ' statue?',
            'a' => 'Yes. Send a reference photo on WhatsApp for personalised size, posture or painting.',
        ],
    ];

    return [
        'title' => $title,
        'description' => $description,
        'keywords' => implode(', ', array_unique(array_merge($keywords, [
            'buy ' . $name . ' marble statue online',
            'marble murti manufacturer Alwar',
            'Makrana marble statue',
            $site,
        ]))),
        'intro' => $intro,
        'body' => $body,
        'faqs' => $faqs,
    ];
}

function enrich_product_description(array $product): string
{
    $seo = build_product_seo($product);
    return $seo['intro'] . ' ' . $seo['body'];
}
