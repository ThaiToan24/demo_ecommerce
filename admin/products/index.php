<?php include '../admin_header.php'; ?>
<?php
require_once '../../config/database.php';
// Lấy danh mục để filter và chọn khi thêm/sửa sản phẩm
$cat_stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $cat_stmt->fetchAll();
// Lấy danh sách sản phẩm kèm tên danh mục
$sql = 'SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC';
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Product Management</h1>
    <?php if ($msg === 'added'): ?>
        <div class="alert alert-success">Add product successfully!</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-success">Product update successful!</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-success">Product deleted successfully!</div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Product List</h6>
            <a href="add_form.php" class="btn btn-success btn-sm float-right">Add product</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Avatar</th>
                            <th>Inventory</th>
                            <th>Date created</th>
                            <th>Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="8" class="text-center">There are no products yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td><?= $p['id'] ?></td>
                                    <td><?= htmlspecialchars($p['name']) ?></td>
                                    <td><?= number_format($p['price'], 0, ',', '.') ?>₫</td>
                                    <td><?= htmlspecialchars($p['category_name']) ?></td>
                                    <td>
                                      <?php 
                                        $thumbnail = trim($p['thumbnail']);
                                        $img_web_path = '';
                                        if ($thumbnail) {
                                          // Nếu thumbnail là tên file (không chứa dấu /), kiểm tra file trong thư mục product-images
                                          if (strpos($thumbnail, '/') === false) {
                                            $img_web_path = '../../assets/images/product-images/' . $thumbnail;
                                            if (!file_exists(__DIR__ . '/' . $img_web_path)) {
                                              // Nếu file không tồn tại, thử dùng trực tiếp thumbnail (trường hợp admin nhập đường dẫn)
                                              $img_web_path = '../../' . $thumbnail;
                                              if (!file_exists(__DIR__ . '/' . $img_web_path)) {
                                                $img_web_path = '../../assets/images/no-image.png';
                                              }
                                            }
                                          } else {
                                            // Nếu thumbnail là đường dẫn (có dấu /), kiểm tra file trực tiếp
                                            $img_web_path = '../../' . $thumbnail;
                                            if (!file_exists(__DIR__ . '/' . $img_web_path)) {
                                              $img_web_path = '../../assets/images/no-image.png';
                                            }
                                          }
                                        } else {
                                          $img_web_path = '../../assets/images/no-image.png';
                                        }
                                        echo '<img src="' . htmlspecialchars($img_web_path) . '" width="60">';
                                      ?>
                                    </td>
                                    <td><?= $p['stock'] ?></td>
                                    <td><?= $p['created_at'] ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                                        <a href="images.php?id=<?= $p['id'] ?>" class="btn btn-info btn-sm">Ảnh</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../admin_footer.php'; ?>
