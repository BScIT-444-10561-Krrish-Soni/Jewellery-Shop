<?php
session_start();
include "includes/db.php";

/* ================= USER ================= */
$uid = $_SESSION['user_id'] ?? 0;

/* ================= PRODUCT ID ================= */
if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit;
}
$pid = (int)$_GET['id'];

/* ================= FETCH PRODUCT ================= */
$productQ = mysqli_query($conn,"
    SELECT * FROM products WHERE id=$pid AND status=1
");

if(mysqli_num_rows($productQ)==0){
    header("Location: shop.php");
    exit;
}

$product = mysqli_fetch_assoc($productQ);

/* ================= RELATED PRODUCTS ================= */
$related = mysqli_query($conn,"
    SELECT * FROM products 
    WHERE category='{$product['category']}'
    AND id!=$pid
    AND status=1
    LIMIT 4
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['name']) ?> | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f7f7f7}

/* PRODUCT */
.product-img{
  width:100%;
  border-radius:18px;
  object-fit:cover;
}
.price{color:var(--gold);font-size:28px;font-weight:600}
.category{font-size:14px;color:#888}

/* BUTTON */
.btn-gold{background:var(--gold);color:#fff;border:none}
.btn-gold:hover{background:#b08f3c}

/* QTY */
.qty-box input{text-align:center}

/* CARD */
.related-card{
  border:none;
  border-radius:16px;
  overflow:hidden;
  transition:.3s;
}
.related-card:hover{
  transform:translateY(-8px);
  box-shadow:0 15px 35px rgba(0,0,0,.12);
}
.related-card img{height:220px;object-fit:cover}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">Krrish Jewelry</a>
<ul class="navbar-nav ms-auto gap-3">
<li><a class="nav-link" href="index.php">Home</a></li>
<li><a class="nav-link" href="shop.php">Shop</a></li>
<li><a class="nav-link" href="cart.php"><i class="bi bi-cart"></i> Cart</a></li>
</ul>
</div>
</nav>

<div class="container py-5 mt-5">

<!-- PRODUCT DETAILS -->
<div class="row g-5 align-items-center">

<div class="col-md-6">
<img src="uploads/products/<?= htmlspecialchars($product['image']) ?>" class="product-img shadow-sm">
</div>

<div class="col-md-6">
<h2 style="font-family:'Playfair Display'"><?= htmlspecialchars($product['name']) ?></h2>
<p class="category"><?= htmlspecialchars($product['category']) ?></p>

<p class="price">₹<?= number_format($product['price']) ?></p>

<p class="text-muted">
<?= nl2br(htmlspecialchars($product['description'] ?? 'Beautifully handcrafted premium jewelry.')) ?>
</p>

<!-- QTY + CART -->
<div class="row g-3 align-items-center mt-4">
<div class="col-md-4">
<div class="input-group qty-box">
<button class="btn btn-outline-secondary" onclick="changeQty(-1)">−</button>
<input type="number" id="qty" value="1" min="1" class="form-control">
<button class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
</div>
</div>

<div class="col-md-8">
<?php if($uid){ ?>
<a id="addCart"
   href="cart.php?add=<?= $product['id'] ?>"
   class="btn btn-gold btn-lg w-100">
Add to Cart
</a>
<?php } else { ?>
<a href="auth/login.php" class="btn btn-secondary btn-lg w-100">
Login to Buy
</a>
<?php } ?>
</div>
</div>

<!-- EXTRA INFO -->
<div class="row mt-4">
<div class="col-md-6">
<ul class="list-unstyled small text-muted">
<li>✔ Certified Jewelry</li>
<li>✔ Free Delivery</li>
<li>✔ Easy Returns</li>
</ul>
</div>
</div>

</div>
</div>

<!-- RELATED PRODUCTS -->
<section class="py-5 bg-light">
<div class="container">
<h4 class="mb-4" style="font-family:'Playfair Display'">You may also like</h4>

<div class="row g-4">
<?php while($r=mysqli_fetch_assoc($related)){ ?>
<div class="col-md-3">
<div class="card related-card h-100">
<img src="uploads/products/<?= htmlspecialchars($r['image']) ?>">

<div class="card-body text-center">
<h6><?= htmlspecialchars($r['name']) ?></h6>
<p class="price fs-6">₹<?= number_format($r['price']) ?></p>

<div class="d-flex justify-content-center gap-2">
<a href="product-details.php?id=<?= $r['id'] ?>" class="btn btn-outline-dark btn-sm">
View
</a>
<a href="cart.php?add=<?= $r['id'] ?>" class="btn btn-gold btn-sm">
Add
</a>
</div>
</div>
</div>
</div>
<?php } ?>
</div>
</div>
</section>

<script>
function changeQty(v){
 let q=document.getElementById("qty");
 let n=parseInt(q.value)+v;
 if(n<1) n=1;
 q.value=n;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
