<?php
session_start();
include 'header.php';

// Xử lý xóa sản phẩm
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: cart.php');
    exit;
}
?>

<!--end top header-->

<!--start page content-->
<div class="page-content">
  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page">Cart</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->

  <?php
  $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
  ?>
  <div class="d-flex align-items-center px-3 py-2 border mb-4">
    <div class="text-start">
      <h4 class="mb-0 h4 fw-bold">My Bag (<?= array_sum(array_column($cart, 'qty')) ?> items)</h4>
    </div>
    <div class="ms-auto">
      <a href="index.php" class="btn btn-light btn-ecomm">Continue shopping</a>
    </div>
  </div>
  <div class="row g-4">
    <div class="col-12 col-xl-8">
      <?php if (empty($cart)): ?>
        <div class="alert alert-info">Your cart is empty.</div>
      <?php else: ?>
        <?php foreach ($cart as $item): ?>
          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/product-images/<?= htmlspecialchars($item['thumbnail']) ?>" width="150" alt="<?= htmlspecialchars($item['name']) ?>">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0"><?= htmlspecialchars($item['name']) ?></h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold"><?= number_format($item['price'], 0, ',', '.') ?>₫</div>
                  </div>
                  <div class="mt-3 hstack gap-2">
                    <span>Quantity: <?= $item['qty'] ?></span>
                  </div>
                </div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-ecomm btn-danger" onclick="return confirm('Remove this item?')"><i class="bi bi-x-lg me-2"></i>Remove</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div class="col-12 col-xl-4">
      <div class="card rounded-0 mb-3">
        <div class="card-body">
          <h5 class="fw-bold mb-4">Order Summary</h5>
          <div class="hstack align-items-center justify-content-between">
            <p class="mb-0">Bag Total</p>
            <p class="mb-0">$599.00</p>
          </div>
          <hr>
          <div class="hstack align-items-center justify-content-between">
            <p class="mb-0">Bag discount</p>
            <p class="mb-0 text-success">- $178.00</p>
          </div>
          <hr>
          <div class="hstack align-items-center justify-content-between">
            <p class="mb-0">Delivery</p>
            <p class="mb-0">$29.00</p>
          </div>
          <hr>
          <div class="hstack align-items-center justify-content-between fw-bold text-content">
            <p class="mb-0">Total Amount</p>
            <p class="mb-0">$393.00</p>
          </div>
          <div class="d-grid mt-4">
            <button type="button" class="btn btn-dark btn-ecomm py-3 px-5">Place Order</button>
              <script>
                document.addEventListener('DOMContentLoaded', function() {
                  var btn = document.querySelector('.btn-ecomm.py-3.px-5');
                  if (btn) {
                    btn.addEventListener('click', function() {
                      alert('You have successfully purchased the product.');
                    });
                  }
                });
              </script>
          </div>
        </div>
      </div>
      <div class="card rounded-0">
        <div class="card-body">
          <h5 class="fw-bold mb-4">Apply Coupon</h5>
          <div class="input-group">
            <input type="text" class="form-control rounded-0" placeholder="Enter coupon code">
            <button class="btn btn-dark btn-ecomm rounded-0" type="button">Apply</button>
          </div>
        </div>
      </div>


    </div>
  </div><!--end row-->

</div>
</section>
<!--start prodtryuhiytuuct details-->




</div>
<!--end page content--><!--end page content-->
<!--end page content-->


<?php include 'footer.php'; ?>
</div>
</div>
<div class="offcanvas-footer p-3 border-top">
  <div class="d-grid">
    <button type="button" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Checkout</button>
  </div>
</div>

</div>
<!--end cat-->


<!--start size modal-->
<div class="modal" id="SizeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-0">
      <div class="modal-body">
        <div class="d-flex gap-3">
          <div class="product-img">
            <img src="assets/images/featured-products/01.webp" width="80" alt="">
          </div>
          <div class="product-info flex-grow-1">
            <h6 class="fw-bold mb-0">AKS - Checked Straight Kurta</h6>
            <div class="product-price d-flex align-items-center gap-2 mt-2">
              <div class="h6 fw-bold">$458</div>
              <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
              <div class="h6 fw-bold text-danger">(70% off)</div>
            </div>
          </div>
          <div class="">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <hr>
        <div class="size-chart mt-4">
          <h5 class="fw-bold mb-4">Select Size</h5>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="">
              <button type="button">XS</button>
            </div>
            <div class="">
              <button type="button">S</button>
            </div>
            <div class="">
              <button type="button">M</button>
            </div>
            <div class="">
              <button type="button">L</button>
            </div>
            <div class="">
              <button type="button">XL</button>
            </div>
            <div class="">
              <button type="button">XXL</button>
            </div>
            <div class="">
              <button type="button">3XL</button>
            </div>
            <div class="">
              <button type="button">4XL</button>
            </div>
            <div class="">
              <button type="button">5XL</button>
            </div>
            <div class="">
              <button type="button">6XL</button>
            </div>
            <div class="">
              <button type="button">7XL</button>
            </div>
            <div class="">
              <button type="button">8XL</button>
            </div>
          </div>
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-dark btn-ecomm">Done</button>
        </div>

      </div>
    </div>
  </div>
</div>
<!--end size modal-->


<!--start qty modal-->
<div class="modal" id="QtyModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content rounded-0">
      <div class="modal-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="">
            <h5 class="fw-bold mb-0">Select Quantity</h5>
          </div>
          <div class="">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <hr>
        <div class="size-chart">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="">
              <button type="button">1</button>
            </div>
            <div class="">
              <button type="button">2</button>
            </div>
            <div class="">
              <button type="button">3</button>
            </div>
            <div class="">
              <button type="button">4</button>
            </div>
            <div class="">
              <button type="button">5</button>
            </div>
            <div class="">
              <button type="button">6</button>
            </div>
            <div class="">
              <button type="button">7</button>
            </div>
            <div class="">
              <button type="button">8</button>
            </div>
            <div class="">
              <button type="button">9</button>
            </div>
            <div class="">
              <button type="button">10</button>
            </div>
            <div class="">
              <button type="button">11</button>
            </div>
            <div class="">
              <button type="button">12</button>
            </div>
          </div>
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-dark btn-ecomm">Done</button>
        </div>

      </div>
    </div>
  </div>
</div>
<!--end qty modal-->



<!--Start Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
<!--End Back To Top Button-->


<!-- JavaScript files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/loader.js"></script>


</body>

</html>