<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$category = [
    'name' => '', 'slug' => '', 'parent_id' => '', 'description' => '',
    'meta_title' => '', 'meta_description' => '', 'sort_order' => 0, 'status' => 1,
];

if ($id) {
    $stmt = db()->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        flash('error', 'Category not found.');
        redirect(ADMIN_URL . '/categories.php');
    }
    $category = array_merge($category, $existing);
}

$parents = db()->query('SELECT * FROM categories WHERE parent_id IS NULL ORDER BY sort_order, name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($name);
    $parentId = (int) ($_POST['parent_id'] ?? 0) ?: null;
    $description = trim($_POST['description'] ?? '');
    $metaTitle = trim($_POST['meta_title'] ?? '');
    $metaDescription = trim($_POST['meta_description'] ?? '');
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;

    if ($name === '') {
        flash('error', 'Category name is required.');
        redirect(ADMIN_URL . '/category-edit.php' . ($id ? '?id=' . $id : ''));
    }

    if ($parentId === $id) {
        $parentId = null;
    }

    $check = db()->prepare('SELECT id FROM categories WHERE slug = ? AND id != ? LIMIT 1');
    $check->execute([$slug, $id]);
    if ($check->fetch()) {
        $slug .= '-' . time();
    }

    if ($id) {
        db()->prepare('UPDATE categories SET name=?, slug=?, parent_id=?, description=?, meta_title=?, meta_description=?, sort_order=?, status=? WHERE id=?')
            ->execute([$name, $slug, $parentId, $description, $metaTitle ?: null, $metaDescription ?: null, $sortOrder, $status, $id]);
        flash('success', 'Category updated.');
    } else {
        db()->prepare('INSERT INTO categories (name, slug, parent_id, description, meta_title, meta_description, sort_order, status) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$name, $slug, $parentId, $description, $metaTitle ?: null, $metaDescription ?: null, $sortOrder, $status]);
        $id = (int) db()->lastInsertId();
        flash('success', 'Category created.');
    }
    redirect(ADMIN_URL . '/category-edit.php?id=' . $id);
}

$pageTitle = $id ? 'Edit Category' : 'Add Category';
$adminPage = 'categories';
require __DIR__ . '/includes/header.php';
?>

<form class="panel" method="post">
  <div class="form-grid">
    <label>Name *
      <input type="text" name="name" required value="<?= e($category['name']) ?>">
    </label>
    <label>Slug (URL)
      <input type="text" name="slug" value="<?= e($category['slug']) ?>">
      <?php if (!empty($category['slug'])): ?>
        <small class="field-hint">Live: <a href="<?= e(url_category($category['slug'])) ?>" target="_blank"><?= e(url_category($category['slug'])) ?></a></small>
      <?php endif; ?>
    </label>
    <label>Parent Category
      <select name="parent_id">
        <option value="">None (Top level)</option>
        <?php foreach ($parents as $p): ?>
          <?php if ((int) $p['id'] === $id) continue; ?>
          <option value="<?= (int) $p['id'] ?>" <?= (int) $category['parent_id'] === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Sort Order
      <input type="number" name="sort_order" value="<?= e($category['sort_order']) ?>">
    </label>
    <label class="full">Description (on-page content)
      <textarea name="description"><?= e($category['description'] ?? '') ?></textarea>
    </label>
    <label class="full">SEO Meta Title (optional)
      <input type="text" name="meta_title" value="<?= e($category['meta_title'] ?? '') ?>" maxlength="70">
    </label>
    <label class="full">SEO Meta Description (optional)
      <textarea name="meta_description" maxlength="170"><?= e($category['meta_description'] ?? '') ?></textarea>
    </label>
    <label><input type="checkbox" name="status" <?= !empty($category['status']) ? 'checked' : '' ?>> Active</label>
    <div class="full actions">
      <button class="btn" type="submit">Save Category</button>
      <a class="btn btn-secondary" href="<?= ADMIN_URL ?>/categories.php">Back</a>
    </div>
  </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
