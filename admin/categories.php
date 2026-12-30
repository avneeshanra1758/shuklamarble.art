<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    db()->prepare('UPDATE products SET category_id = NULL WHERE category_id = ?')->execute([$id]);
    db()->prepare('UPDATE categories SET parent_id = NULL WHERE parent_id = ?')->execute([$id]);
    db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
    flash('success', 'Category deleted.');
    redirect(ADMIN_URL . '/categories.php');
}

$pageTitle = 'Categories';
$adminPage = 'categories';
$categories = db()->query(
    "SELECT c.*, p.name AS parent_name
     FROM categories c
     LEFT JOIN categories p ON p.id = c.parent_id
     ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.sort_order, c.name"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
  <p style="margin:0;color:var(--muted);"><?= count($categories) ?> categories</p>
  <a class="btn" href="<?= ADMIN_URL ?>/category-edit.php">Add Category</a>
</div>

<div class="panel">
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Slug</th>
        <th>Parent</th>
        <th>Sort</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td><?= $c['parent_id'] ? '— ' : '' ?><?= e($c['name']) ?></td>
          <td><?= e($c['slug']) ?></td>
          <td><?= e($c['parent_name'] ?: '-') ?></td>
          <td><?= (int) $c['sort_order'] ?></td>
          <td><?= $c['status'] ? 'Active' : 'Hidden' ?></td>
          <td class="actions">
            <a class="btn btn-sm btn-secondary" href="<?= ADMIN_URL ?>/category-edit.php?id=<?= (int) $c['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" data-confirm="Delete this category?" href="<?= ADMIN_URL ?>/categories.php?delete=<?= (int) $c['id'] ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
