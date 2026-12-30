<?php
/**
 * Shared category navigation for products/category listing pages.
 * @var array $categoryTree
 * @var int|null $activeCategoryId
 * @var bool $isAllProducts
 */
$activeCategoryId = isset($activeCategoryId) ? (int) $activeCategoryId : null;
$isAllProducts = !empty($isAllProducts);
?>
<nav class="category-chips" aria-label="Browse categories">
  <a class="category-chip<?= $isAllProducts ? ' is-active' : '' ?>" href="<?= e(url_products()) ?>">All Statues</a>
  <?php foreach ($categoryTree as $cat): ?>
    <a
      class="category-chip<?= $activeCategoryId === (int) $cat['id'] ? ' is-active' : '' ?>"
      href="<?= e(url_category($cat['slug'])) ?>"
    ><?= e($cat['name']) ?></a>
    <?php foreach ($cat['children'] as $child): ?>
      <a
        class="category-chip category-chip--child<?= $activeCategoryId === (int) $child['id'] ? ' is-active' : '' ?>"
        href="<?= e(url_category($child['slug'])) ?>"
      ><?= e($child['name']) ?></a>
    <?php endforeach; ?>
  <?php endforeach; ?>
</nav>

<aside class="sidebar catalog-sidebar" aria-label="Marble statue categories">
  <h3>Categories</h3>
  <a class="<?= $isAllProducts ? 'is-active' : '' ?>" href="<?= e(url_products()) ?>">
    <span>All Marble Statues</span>
  </a>
  <?php foreach ($categoryTree as $cat): ?>
    <a
      class="<?= $activeCategoryId === (int) $cat['id'] ? 'is-active' : '' ?>"
      href="<?= e(url_category($cat['slug'])) ?>"
    >
      <span><?= e($cat['name']) ?></span>
    </a>
    <?php foreach ($cat['children'] as $child): ?>
      <a
        class="child<?= $activeCategoryId === (int) $child['id'] ? ' is-active' : '' ?>"
        href="<?= e(url_category($child['slug'])) ?>"
      >
        <span><?= e($child['name']) ?></span>
      </a>
    <?php endforeach; ?>
  <?php endforeach; ?>
</aside>
