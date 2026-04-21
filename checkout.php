<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['user_id'])) header("Location: auth/login.php");

$uid = $_SESSION['user_id'];

// Fetch cart items
$cart = mysqli_query($conn, "
    SELECT c.*, p.name, p.price, p.image
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $uid
");

$total = 0;
$cart_items = [];
while($row = mysqli_fetch_assoc($cart)){
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $cart_items[] = $row;
}

// Fetch user addresses
$addresses = mysqli_query($conn,"SELECT * FROM addresses WHERE user_id=$uid");
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout | Krrish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.product-img { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; }
.card { border-radius: 10px; }
</style>
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">Checkout</h2>
  <div class="row g-4">

    <!-- LEFT: Cart Items + Address -->
    <div class="col-lg-8">

      <!-- Cart Items -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h4 class="mb-3">🛒 Your Cart</h4>
          <?php foreach($cart_items as $row):
            $subtotal = $row['price'] * $row['quantity']; ?>
            <div class="d-flex align-items-center mb-3 border-bottom pb-3">
              <img src="uploads/products/<?= $row['image'] ?>" class="product-img me-3">
              <div class="flex-grow-1">
                <h6 class="mb-1"><?= $row['name'] ?></h6>
                <small class="text-muted">Qty: <?= $row['quantity'] ?></small>
              </div>
              <strong>₹<?= number_format($subtotal) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Address Selection + Form -->
      <form id="checkout-form" method="post" action="place-order.php">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h4 class="mb-3">📍 Delivery Address</h4>
            <?php while($a = mysqli_fetch_assoc($addresses)): ?>
              <div class="form-check border rounded p-3 mb-2">
                <input class="form-check-input" type="radio" name="address_id" value="<?= $a['id'] ?>" required>
                <label class="form-check-label w-100">
                  <strong><?= $a['name'] ?></strong><br>
                  <?= $a['address'] ?>, <?= $a['city'] ?><br>
                  <?= $a['state'] ?> - <?= $a['pincode'] ?><br>
                  📞 <?= $a['phone'] ?>
                </label>
              </div>
            <?php endwhile; ?>
            <a href="add-address.php" class="btn btn-outline-dark mt-2">+ Add New Address</a>
          </div>
        </div>

        <!-- RIGHT: Order Summary + Place Order Button -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="mb-3">Order Summary</h4>
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal</span>
              <span>₹<?= number_format($total) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Shipping</span>
              <span class="text-success">Free</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
              <strong>Total</strong>
              <strong>₹<?= number_format($total) ?></strong>
            </div>

            <!-- Place Order Button -->
            <button type="submit" class="btn btn-dark w-100 btn-lg">Place Order</button>
            <small class="text-muted d-block mt-3 text-center">Cash on Delivery</small>
          </div>
        </div>
      </form>

    </div>

  </div>
</div>

</body>
</html>
