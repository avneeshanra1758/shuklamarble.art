<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$product = [
    'name' => '', 'slug' => '', 'category_id' => '', 'short_desc' => '', 'description' => '',
    'price' => '', 'sale_price' => '', 'sku' => '', 'image' => '', 'height' => '',
    'material' => 'White Marble', 'is_featured' => 0, 'status' => 1,
    'meta_title' => '', 'meta_description' => '',
];

if ($id) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        flash('error', 'Product not found.');
        redirect(ADMIN_URL . '/products.php');
    }
    $product = array_merge($product, $existing);
}

$categories = db()->query('SELECT * FROM categories ORDER BY parent_id IS NOT NULL, sort_order, name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($name);
    $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
    $shortDesc = trim($_POST['short_desc'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $salePrice = $_POST['sale_price'] !== '' ? (float) $_POST['sale_price'] : null;
    $sku = trim($_POST['sku'] ?? '');
    $height = trim($_POST['height'] ?? '');
    $material = trim($_POST['material'] ?? 'White Marble');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $status = isset($_POST['status']) ? 1 : 0;
    $metaTitle = trim($_POST['meta_title'] ?? '');
    $metaDescription = trim($_POST['meta_description'] ?? '');
    $imageName = $product['image'] ?? null;

    if ($name === '') {
        flash('error', 'Product name is required.');
        redirect(ADMIN_URL . '/product-edit.php' . ($id ? '?id=' . $id : ''));
    }

    $check = db()->prepare('SELECT id FROM products WHERE slug = ? AND id != ? LIMIT 1');
    $check->execute([$slug, $id]);
    if ($check->fetch()) {
        $slug .= '-' . time();
    }

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            flash('error', 'Invalid image type.');
            redirect(ADMIN_URL . '/product-edit.php' . ($id ? '?id=' . $id : ''));
        }
        if (!is_dir(UPLOAD_PATH . '/products')) {
            mkdir(UPLOAD_PATH . '/products', 0775, true);
        }
        $imageName = slugify($name) . '-' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . '/products/' . $imageName);
    }

    if ($id) {
        $sql = 'UPDATE products SET category_id=?, name=?, slug=?, short_desc=?, description=?, price=?, sale_price=?, sku=?, image=?, height=?, material=?, is_featured=?, status=?, meta_title=?, meta_description=? WHERE id=?';
        db()->prepare($sql)->execute([
            $categoryId, $name, $slug, $shortDesc, $description, $price, $salePrice, $sku,
            $imageName, $height, $material, $isFeatured, $status, $metaTitle ?: null, $metaDescription ?: null, $id
        ]);
        flash('success', 'Product updated.');
    } else {
        $sql = 'INSERT INTO products (category_id, name, slug, short_desc, description, price, sale_price, sku, image, height, material, is_featured, status, meta_title, meta_description) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        db()->prepare($sql)->execute([
            $categoryId, $name, $slug, $shortDesc, $description, $price, $salePrice, $sku,
            $imageName, $height, $material, $isFeatured, $status, $metaTitle ?: null, $metaDescription ?: null
        ]);
        $id = (int) db()->lastInsertId();
        flash('success', 'Product created.');
    }
    redirect(ADMIN_URL . '/product-edit.php?id=' . $id);
}

$pageTitle = $id ? 'Edit Product' : 'Add Product';
$adminPage = 'products';
require __DIR__ . '/includes/header.php';
?>

<form class="panel" method="post" enctype="multipart/form-data">
  <div class="form-grid">
    <label>Name *
      <input type="text" name="name" required value="<?= e($product['name']) ?>">
    </label>
    <label>Slug (URL)
      <input type="text" name="slug" value="<?= e($product['slug']) ?>" placeholder="auto-generated">
      <?php if (!empty($product['slug'])): ?>
        <small class="field-hint">Live: <a href="<?= e(url_product($product['slug'])) ?>" target="_blank"><?= e(url_product($product['slug'])) ?></a></small>
      <?php endif; ?>
    </label>
    <label>Category
      <select name="category_id">
        <option value="">Select category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= (int) $product['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
            <?= $cat['parent_id'] ? '— ' : '' ?><?= e($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>SKU
      <input type="text" name="sku" value="<?= e($product['sku'] ?? '') ?>">
    </label>
    <label>Price *
      <input type="number" step="0.01" name="price" required value="<?= e($product['price']) ?>">
    </label>
    <label>Sale Price
      <input type="number" step="0.01" name="sale_price" value="<?= e($product['sale_price'] ?? '') ?>">
    </label>
    <label>Height
      <input type="text" name="height" value="<?= e($product['height'] ?? '') ?>" placeholder="e.g. 3 ft">
    </label>
    <label>Material
      <input type="text" name="material" value="<?= e($product['material'] ?? '') ?>">
    </label>
    <label class="full">Short Description
      <textarea name="short_desc"><?= e($product['short_desc'] ?? '') ?></textarea>
    </label>
    <label class="full">Full Description
      <textarea name="description"><?= e($product['description'] ?? '') ?></textarea>
    </label>

    <label class="full">SEO Meta Title (optional — leave blank for auto SEO)
      <input type="text" name="meta_title" value="<?= e($product['meta_title'] ?? '') ?>" maxlength="70">
    </label>
    <label class="full">SEO Meta Description (optional)
      <textarea name="meta_description" maxlength="170"><?= e($product['meta_description'] ?? '') ?></textarea>
    </label>

    <label>Image
      <input type="file" name="image" accept="image/*">
    </label>
    <div>
      <?php if (!empty($product['image'])): ?>
        <img class="thumb" style="width:100px;height:100px;" src="<?= e(product_image($product['image'])) ?>" alt="">
      <?php endif; ?>
      <label style="margin-top:.7rem;"><input type="checkbox" name="is_featured" <?= !empty($product['is_featured']) ? 'checked' : '' ?>> Featured</label>
      <label><input type="checkbox" name="status" <?= !empty($product['status']) ? 'checked' : '' ?>> Active</label>
    </div>
    <div class="full actions">
      <button class="btn" type="submit">Save Product</button>
      <a class="btn btn-secondary" href="<?= ADMIN_URL ?>/products.php">Back</a>
    </div>
  </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
