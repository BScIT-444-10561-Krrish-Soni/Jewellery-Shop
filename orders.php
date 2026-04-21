<?php
session_start();
include "includes/db.php";

/* ================= LOGIN PROTECTION ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

/* ================= FETCH ORDERS ================= */
$orders = mysqli_query($conn,"
    SELECT * FROM orders 
    WHERE user_id = $user_id
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f5f6f8}
h2,h5{font-family:'Playfair Display'}

.hero{
  background:linear-gradient(120deg,#fff,#fdf8ee);
  border-radius:22px;
  padding:35px;
}

.order-card{
  background:#fff;
  border-radius:20px;
  padding:22px;
  transition:.35s;
  position:relative;
  overflow:hidden;
}
.order-card::after{
  content:"";
  position:absolute;
  top:0;
  left:0;
  height:100%;
  width:4px;
  background:var(--gold);
  opacity:.6;
}
.order-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 45px rgba(0,0,0,.15);
}

.order-id{font-weight:600;font-size:16px}
.price{color:var(--gold);font-weight:600}

.status{
  font-size:12px;
  padding:6px 16px;
  border-radius:30px;
  font-weight:500;
}
.status.Pending{background:#fff3cd;color:#856404}
.status.Processing{background:#cfe2ff;color:#084298}
.status.Shipped{background:#e7f1ff;color:#0a58ca}
.status.Delivered{background:#d1e7dd;color:#0f5132}
.status.Cancelled{background:#f8d7da;color:#842029}

.progress-track{
  display:flex;
  gap:6px;
  margin-top:10px;
}
.progress-track span{
  flex:1;
  height:6px;
  border-radius:10px;
  background:#e9ecef;
}
.progress-track .active{
  background:var(--gold);
}

.empty-box{
  background:#fff;
  border-radius:22px;
  padding:60px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">Krrish Jewelry</a>
<div class="ms-auto">
<a href="shop.php" class="btn btn-outline-dark btn-sm me-2">Shop</a>
<a href="cart.php" class="btn btn-outline-dark btn-sm">
<i class="bi bi-cart"></i> Cart
</a>
</div>
</div>
</nav>

<div class="container py-5">

<!-- HERO -->
<div class="hero mb-5 shadow-sm">
<h2 class="mb-2">My Orders</h2>
<p class="text-muted mb-0">Track your purchases & delivery status</p>
</div>

<?php if(mysqli_num_rows($orders) > 0){ ?>

<div class="row g-4">
<?php while($o = mysqli_fetch_assoc($orders)){ ?>

<div class="col-lg-6">
<div class="order-card">

<div class="d-flex justify-content-between align-items-center mb-1">
<div class="order-id">
<i class="bi bi-bag-check me-1"></i>
Order #<?= $o['id'] ?>
</div>
<div class="status <?= htmlspecialchars($o['status']) ?>">
<?= htmlspecialchars($o['status']) ?>
</div>
</div>

<div class="row small text-muted">
<div class="col">
<i class="bi bi-calendar-event me-1"></i>
<?= date("d M Y", strtotime($o['created_at'])) ?>
</div>
<div class="col text-end">
<i class="bi bi-cash me-1"></i> Cash on Delivery
</div>
</div>

<!-- ORDER PROGRESS -->
<div class="progress-track">
<span class="active"></span>
<span class="<?= in_array($o['status'],['Processing','Shipped','Delivered'])?'active':'' ?>"></span>
<span class="<?= in_array($o['status'],['Shipped','Delivered'])?'active':'' ?>"></span>
<span class="<?= $o['status']=='Delivered'?'active':'' ?>"></span>
</div>

<hr>

<div class="d-flex justify-content-between align-items-center">
<div>
<div class="small text-muted">Total Amount</div>
<div class="price fs-5">₹<?= number_format($o['total']) ?></div>
</div>

<a href="order-details.php?id=<?= $o['id'] ?>" 
   class="btn btn-outline-dark btn-sm">
<i class="bi bi-eye"></i> View Details
</a>
</div>

</div>
</div>

<?php } ?>
</div>

<?php } else { ?>

<!-- EMPTY STATE -->
<div class="empty-box text-center shadow-sm">
<i class="bi bi-bag-x fs-1 text-muted"></i>
<h4 class="mt-3">No orders yet</h4>
<p class="text-muted">Looks like you haven’t shopped with us yet</p>
<a href="shop.php" class="btn btn-dark mt-3">
<i class="bi bi-gem me-1"></i> Start Shopping
</a>
</div>

<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
