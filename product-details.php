<?php
include 'header.php';
require_once 'config/database.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo '<div class="container py-5"><div class="alert alert-danger">No products found.</div></div>';
    include 'footer.php';
    exit;
}
$stmt = $pdo->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    echo '<div class="container py-5"><div class="alert alert-danger">No products found.</div></div>';
    include 'footer.php';
    exit;
}
?>
<div class="page-content">
  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="categories.php">Category</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->
  <!--start product details-->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-xl-7">
          <div class="product-images">
            <div class="row row-cols-2 g-3">
              <div class="col">
                <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>">
                  <img src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>" class="img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-5">
          <div class="product-info">
            <h4 class="product-title fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h4>
            <p class="mb-0">Category: <?= htmlspecialchars($product['category_name']) ?></p>
            <hr>
            <div class="product-price d-flex align-items-center gap-3">
              <div class="h4 fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</div>
            </div>
            <p class="fw-bold mb-0 mt-1 text-success">In stock: <?= (int)$product['stock'] ?></p>
            <div class="mt-3">
              <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-lg btn-dark btn-ecomm px-5 py-3 col-lg-6"><i class="bi bi-basket2 me-2"></i>Add to cart</a>
              <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3"><i class="bi bi-suit-heart me-2"></i>Favourite</a>
            </div>
            <hr class="my-3">
            <div class="product-info">
              <h6 class="fw-bold mb-3">Product Description</h6>
              <p><?= nl2br(htmlspecialchars($product['descriptions'])) ?></p>
            </div>
          </div>
        </div>
      </div><!--end row-->
    </div>
  </section>
</div>
<!--end page content-->
<?php include 'footer.php'; ?>
  <!--end breadcrumb-->
