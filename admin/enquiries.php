<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM enquiries WHERE id = ?')->execute([(int) $_GET['delete']]);
    flash('success', 'Enquiry deleted.');
    redirect(ADMIN_URL . '/enquiries.php');
}

$pageTitle = 'Enquiries';
$adminPage = 'enquiries';
$rows = db()->query('SELECT * FROM enquiries ORDER BY id DESC')->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<div class="panel">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Product</th>
        <th>Message</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="7">No enquiries yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int) $row['id'] ?></td>
          <td>
            <?= e($row['name']) ?><br>
            <small><?= e($row['email'] ?: '') ?> <?= e($row['city'] ? '· ' . $row['city'] : '') ?></small>
          </td>
          <td>
            <a href="tel:<?= e($row['phone']) ?>"><?= e($row['phone']) ?></a><br>
            <a class="btn btn-sm" style="margin-top:.35rem;background:#128c7e;" target="_blank"
               href="<?= e(whatsapp_link('Namaste ' . $row['name'] . ', regarding your enquiry for ' . ($row['product_name'] ?: 'marble statue') . '.')) ?>">WhatsApp</a>
          </td>
          <td>
            <?= e($row['product_name'] ?: 'General') ?><br>
            <?php if ($row['product_price']): ?><small><?= e(money($row['product_price'])) ?></small><?php endif; ?>
          </td>
          <td style="max-width:260px;"><?= e($row['message']) ?></td>
          <td><?= e(date('d M Y, h:i A', strtotime($row['created_at']))) ?></td>
          <td>
            <a class="btn btn-sm btn-danger" data-confirm="Delete enquiry?" href="<?= ADMIN_URL ?>/enquiries.php?delete=<?= (int) $row['id'] ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
