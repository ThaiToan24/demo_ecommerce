<?php
include 'admin_header.php';
require_once '../config/database.php';

// Lấy danh sách đơn hàng
$stmt = $pdo->query('SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC');
$orders = $stmt->fetchAll();
?>
<div class="container py-4">
  <h2 class="mb-4">Manage Orders</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Total amount</th>
        <th>Status</th>
        <th>Date created</th>
        <th>Operation</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= $order['id'] ?></td>
        <td><?= htmlspecialchars($order['user_name']) ?></td>
        <td><?= number_format($order['total'], 0, ',', '.') ?>₫</td>
        <td><?= htmlspecialchars($order['status']) ?></td>
        <td><?= $order['created_at'] ?></td>
        <td>
          <a href="order_view.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-info">See</a>
          <a href="order_delete.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa đơn hàng này?')">Xóa</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'admin_footer.php'; ?>
