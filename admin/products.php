<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    if ($row && $row['image']) {
        $path = UPLOAD_PATH . '/products/' . $row['image'];
        if (is_file($path)) {
            @unlink($path);
        }
    }
    flash('success', 'Product deleted.');
    redirect(ADMIN_URL . '/products.php');
}

$pageTitle = 'Products';
$adminPage = 'products';
$products = db()->query(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     ORDER BY p.id DESC"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
  <p style="margin:0;color:var(--muted);"><?= count($products) ?> products</p>
  <a class="btn" href="<?= ADMIN_URL ?>/product-edit.php">Add Product</a>
</div>

<div class="panel">
  <table>
    <thead>
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Featured</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><img class="thumb" src="<?= e(product_image($p['image'])) ?>" alt=""></td>
          <td><?= e($p['name']) ?></td>
          <td><?= e($p['category_name'] ?: '-') ?></td>
          <td><?= e(money($p['price'])) ?></td>
          <td><?= $p['is_featured'] ? 'Yes' : 'No' ?></td>
          <td><?= $p['status'] ? 'Active' : 'Hidden' ?></td>
          <td class="actions">
            <a class="btn btn-sm btn-secondary" href="<?= ADMIN_URL ?>/product-edit.php?id=<?= (int) $p['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" data-confirm="Delete this product?" href="<?= ADMIN_URL ?>/products.php?delete=<?= (int) $p['id'] ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
