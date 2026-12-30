<?php
/** @var array $product */
$hasSale = !empty($product['sale_price']) && (float) $product['sale_price'] > 0 && (float) $product['sale_price'] < (float) $product['price'];
$price = $hasSale ? (float) $product['sale_price'] : (float) $product['price'];
$wa = whatsapp_link(buy_whatsapp_message($product));
$sizeLabel = !empty($product['height']) ? $product['height'] : seo_infer_size((string) $product['name']);
$catSlugAttr = $product['category_slug'] ?? '';
?>
<article class="product-card" data-category="<?= e($catSlugAttr) ?>">
  <a class="product-card__media" href="<?= e(url_product($product['slug'])) ?>">
    <img
      src="<?= e(product_image($product['image'] ?? null)) ?>"
      alt="<?= e($product['name']) ?> - handcrafted marble murti by Shukla Marble Art Alwar"
      loading="lazy"
      decoding="async"
      width="500"
      height="500"
    >
    <?php if (!empty($product['is_featured'])): ?>
      <span class="badge">Featured</span>
    <?php endif; ?>
    <?php if ($hasSale): ?>
      <span class="badge badge--sale">Offer</span>
    <?php endif; ?>
  </a>
  <div class="product-card__body">
    <?php if (!empty($product['category_name'])): ?>
      <p class="product-card__cat">
        <?php if (!empty($product['category_slug'])): ?>
          <a href="<?= e(url_category($product['category_slug'])) ?>"><?= e($product['category_name']) ?></a>
        <?php else: ?>
          <?= e($product['category_name']) ?>
        <?php endif; ?>
      </p>
    <?php endif; ?>
    <h3><a href="<?= e(url_product($product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
    <div class="product-card__price-row">
      <p class="product-card__price"><?= e(money($price)) ?></p>
      <?php if ($hasSale): ?>
        <span class="product-card__mrp"><?= e(money($product['price'])) ?></span>
      <?php endif; ?>
      <?php if ($sizeLabel !== ''): ?>
        <span class="product-card__size"><?= e($sizeLabel) ?></span>
      <?php endif; ?>
    </div>
    <div class="product-card__actions">
      <a class="btn btn-whatsapp btn-sm" href="<?= e($wa) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20zm4.4-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.5l.4-.5.1-.3v-.3c0-.1-.5-1.2-.7-1.6s-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a8.8 8.8 0 0 0 3.5 3.1c1.3.6 1.8.6 2.4.5.4-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1-.2-.2-.4-.3z"/></svg>
        WhatsApp
      </a>
      <a class="btn btn-call btn-sm" href="<?= e(call_link()) ?>">
        <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
        Call
      </a>
    </div>
  </div>
</article>
