<?php
session_start();
require_once 'config/database.php';
include 'header.php';

// Lấy giỏ hàng từ session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Nếu giỏ hàng rỗng, chuyển về trang chủ
if (empty($cart)) {
    header('Location: index.php');
    exit;
}

// Xử lý đặt hàng khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $customer_address = trim($_POST['customer_address'] ?? '');

    if ($customer_name && $customer_phone && $customer_address) {
        // Lưu đơn hàng vào bảng orders (giả sử đã có bảng orders)
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_phone, customer_address, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$customer_name, $customer_phone, $customer_address]);
        $order_id = $pdo->lastInsertId();

        // Lưu chi tiết đơn hàng vào bảng order_items (giả sử đã có bảng order_items)
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, qty) VALUES (?, ?, ?, ?, ?)");
        foreach ($cart as $item) {
            $stmt_item->execute([
                $order_id,
                $item['id'],
                $item['name'],
                $item['price'],
                $item['qty']
            ]);
        }

        // Xóa giỏ hàng
        unset($_SESSION['cart']);

        // Chuyển hướng về trang chủ sau khi đặt hàng thành công
        header('Location: index.php');
        exit;
    } else {
        $error = "Please enter complete information!";
    }
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4";>Order Payment</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="row">
        <div class="col-lg-7">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone number</label>
                    <input type="text" name="customer_phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="customer_address" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success px-5">Order Confirmation</button>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header fw-bold">Products in order</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <b><?= htmlspecialchars($item['name']) ?></b>
                                <div class="small text-muted">x<?= $item['qty'] ?></div>
                            </div>
                            <span><?= number_format($item['price'], 0, ',', '.') ?>₫</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="card-footer fw-bold">
                    Total amount: 
                    <?php
                        $total = 0;
                        foreach ($cart as $item) {
                            $total += $item['price'] * $item['qty'];
                        }
                        echo number_format($total, 0, ',', '.') . '₫';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php';