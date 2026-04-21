<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_SESSION['order_id'];

// Fetch order details
$order_res = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id LIMIT 1");
$order = mysqli_fetch_assoc($order_res);

// Fetch order items with product details
$items_res = mysqli_query($conn, "
    SELECT oi.*, p.name, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id=$order_id
");

// Retrieve delivery address & payment method from session
$address = $_SESSION['order_address'] ?? null;
$payment_method = $_SESSION['payment_method'] ?? 'Razorpay';

// Define Amazon-style tracking steps
$steps = ['Ordered', 'Processed', 'Shipped', 'Out for Delivery', 'Delivered'];
$current_step = array_search($order['status'], $steps);
if($current_step === false) $current_step = 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Confirmed | Krrish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
.card { max-width: 900px; margin: auto; }
.stepper { display: flex; justify-content: space-between; position: relative; margin-top: 30px; }
.stepper::before { content: ''; position: absolute; top: 15px; left: 0; right: 0; height: 3px; background: #dee2e6; z-index: 0; }
.step { position: relative; text-align: center; width: 20%; z-index: 1; }
.step-circle { width: 30px; height: 30px; border-radius: 50%; background: #dee2e6; margin: auto; line-height: 30px; color: #fff; }
.step.active .step-circle { background: #198754; }
.step-label { margin-top: 8px; font-size: 0.85rem; }
</style>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-sm p-4">
    <h1 class="text-success mb-3 text-center">✅ Order Placed Successfully!</h1>
    <p class="fs-5 text-center">Thank you for shopping with <strong>Krrish</strong></p>

    <div class="row mt-4">
      <!-- Left Column: Order & Products -->
      <div class="col-lg-6">
        <h5>Order ID: <strong>#<?= $order['id'] ?></strong></h5>
        <p>Placed on: <?= date("d M Y, h:i A", strtotime($order['created_at'])) ?></p>
        <p>Status: <span class="badge bg-warning text-dark"><?= $order['status'] ?></span></p>

        <h5 class="mt-4">Products</h5>
        <?php 
        $grand_total = 0;
        while($item = mysqli_fetch_assoc($items_res)):
            $subtotal = $item['price'] * $item['quantity'];
            $grand_total += $subtotal;
        ?>
        <div class="d-flex align-items-center mb-2">
          <img src="uploads/products/<?= $item['image'] ?>" class="product-img me-3">
          <div class="flex-grow-1">
            <strong><?= $item['name'] ?></strong><br>
            <small>Qty: <?= $item['quantity'] ?></small>
          </div>
          <span>₹<?= number_format($subtotal) ?></span>
        </div>
        <?php endwhile; ?>

        <hr>
        <div class="d-flex justify-content-between mb-4">
          <strong>Total</strong>
          <strong>₹<?= number_format($grand_total) ?></strong>
        </div>
      </div>

      <!-- Right Column: Address & Payment -->
      <div class="col-lg-6">
        <?php if($address): ?>
        <h5>Delivery Address</h5>
        <p>
          <strong><?= $address['name'] ?></strong><br>
          <?= $address['address'] ?>, <?= $address['city'] ?><br>
          <?= $address['state'] ?> - <?= $address['pincode'] ?><br>
          📞 <?= $address['phone'] ?>
        </p>
        <?php endif; ?>

        <h5>Payment Method</h5>
        <p><?= $payment_method ?></p>

        <h5 class="mt-4">Order Tracking</h5>
        <div class="stepper">
          <?php foreach($steps as $i => $step_name): ?>
            <div class="step <?= $i <= $current_step ? 'active' : '' ?>">
              <div class="step-circle"><?= $i+1 ?></div>
              <div class="step-label"><?= $step_name ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="orders.php" class="btn btn-dark me-2">View My Orders</a>
      <a href="index.php" class="btn btn-outline-dark">Continue Shopping</a>
    </div>
  </div>
</div>

</body>
</html>
