<?php
session_start();
include "includes/db.php";

/* ================= USER ================= */
$uid = $_SESSION['user_id'] ?? 0;

/* ================= FETCH SLIDERS ================= */
$sliders = mysqli_query($conn,"
    SELECT * FROM sliders 
    WHERE status=1 
    ORDER BY sort_order ASC
");

/* ================= CATEGORY FILTER ================= */
$categoryFilter = "";
if(isset($_GET['category']) && $_GET['category'] != ""){
    $cat = mysqli_real_escape_string($conn, $_GET['category']);
    $categoryFilter = "AND category='$cat'";
}

/* ================= FETCH PRODUCTS ================= */
$products = mysqli_query($conn,"
    SELECT * FROM products 
    WHERE status=1 $categoryFilter
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shop | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f7f7f7}

/* NAVBAR */
/* NAVBAR UPGRADE */
.navbar {
  padding: 12px 0;
}

.navbar-brand span {
  color: var(--gold);
}

.nav-link {
  font-weight: 500;
  color: #333 !important;
  position: relative;
}

.nav-link:hover {
  color: var(--gold) !important;
}

.nav-link.active {
  color: var(--gold) !important;
  font-weight: 600;
}

.nav-link::after {
  content: "";
  position: absolute;
  width: 0;
  height: 2px;
  left: 0;
  bottom: -4px;
  background: var(--gold);
  transition: .3s;
}

.nav-link:hover::after,
.nav-link.active::after {
  width: 100%;
}

.nav-btn {
  padding: 6px 18px;
  border-radius: 30px;
  font-size: 14px;
}

.btn-outline-gold {
  border: 1px solid var(--gold);
  color: var(--gold);
}

.btn-outline-gold:hover {
  background: var(--gold);
  color: #fff;
}


/* SLIDER */
.carousel-item{height:85vh;min-height:520px}
.carousel-item img{width:100%;height:100%;object-fit:cover;filter:brightness(65%)}
.carousel-caption{bottom:35%}
.carousel-caption h1{font-family:'Playfair Display';font-size:58px}
.carousel-caption p{font-size:18px}

/* BUTTON */
.btn-gold{background:var(--gold);color:#fff;border:none;padding:10px 28px}
.btn-gold:hover{background:#b08f3c}

/* FILTER */
.filter-bar{position:sticky;top:70px;z-index:9}
.filter-bar a{border-radius:30px;padding:6px 18px}

/* PRODUCT CARD */
.product-card{
  border:none;
  border-radius:20px;
  overflow:hidden;
  transition:.4s;
  background:#fff;
}
.product-card:hover{
  transform:translateY(-10px);
  box-shadow:0 20px 45px rgba(0,0,0,.12);
}
.product-card img{height:280px;object-fit:cover}
.price{color:var(--gold);font-weight:600;font-size:18px}

/* ICON BUTTON */
.icon-btn{
  width:46px;
  height:46px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
}
.icon-btn:hover{opacity:.9}

/* FOOTER */
.footer{background:#111;color:#bbb}
.footer p{margin:0;font-size:14px}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
  <div class="container">

    <a class="navbar-brand fw-bold" href="index.php">
      Krrish <span>Jewelry</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#shopNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="shopNav">
      <ul class="navbar-nav ms-auto align-items-center gap-3">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" href="shop.php">Shop</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="cart.php">
            <i class="bi bi-cart fs-5"></i>
          </a>
        </li>

        <?php if($uid){ ?>
          <li class="nav-item">
            <a class="nav-link" href="orders.php">Orders</a>
          </li>

          <li class="nav-item">
            <a class="btn btn-outline-gold nav-btn" href="auth/logout.php">
              Logout
            </a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="btn btn-outline-gold nav-btn" href="auth/login.php">
              Login
            </a>
          </li>
        <?php } ?>

      </ul>
    </div>
  </div>
</nav>


<!-- SLIDER -->
<div id="mainSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
<div class="carousel-inner">

<?php $active=true; while($s=mysqli_fetch_assoc($sliders)){ ?>
<div class="carousel-item <?= $active?'active':'' ?>">
<img src="assets/images/slider/<?= htmlspecialchars($s['image']) ?>">
<div class="carousel-caption text-start">
<h1><?= htmlspecialchars($s['title']) ?></h1>
<p><?= htmlspecialchars($s['subtitle']) ?></p>
<a href="#products" class="btn btn-gold mt-3">Explore Collection</a>
</div>
</div>
<?php $active=false; } ?>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>
</div>

<!-- FILTER -->
<section class="py-4 bg-white shadow-sm filter-bar">
<div class="container text-center">
<a href="shop.php" class="btn btn-outline-dark btn-sm me-2">All</a>
<a href="?category=Necklace" class="btn btn-outline-dark btn-sm me-2">Necklaces</a>
<a href="?category=Ring" class="btn btn-outline-dark btn-sm me-2">Rings</a>
<a href="?category=Earring" class="btn btn-outline-dark btn-sm me-2">Earrings</a>
<a href="?category=Bracelet" class="btn btn-outline-dark btn-sm">Bracelets</a>
</div>
</section>

<!-- PRODUCTS -->
<section class="py-5" id="products">
<div class="container">
<div class="row g-4">

<?php if(mysqli_num_rows($products)>0){ while($row=mysqli_fetch_assoc($products)){ ?>
<div class="col-xl-3 col-lg-4 col-md-6">
<div class="card product-card h-100">

<img src="uploads/products/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">

<div class="card-body text-center">
<h6><?= htmlspecialchars($row['name']) ?></h6>
<p class="price">₹<?= number_format($row['price']) ?></p>

<div class="d-flex justify-content-center gap-3 mt-3">

<a href="product-details.php?id=<?= $row['id'] ?>" 
   class="btn btn-outline-dark icon-btn"
   title="View Details">
<i class="bi bi-eye"></i>
</a>

<?php if($uid){ ?>
<a href="cart.php?add=<?= $row['id'] ?>" 
   class="btn btn-gold icon-btn"
   title="Add to Cart">
<i class="bi bi-cart-plus"></i>
</a>
<?php } else { ?>
<a href="auth/login.php" 
   class="btn btn-gold icon-btn"
   title="Login to Buy">
<i class="bi bi-lock"></i>
</a>
<?php } ?>

</div>
</div>
</div>
</div>
<?php } } else { ?>

<div class="text-center py-5">
<i class="bi bi-search fs-1 text-muted"></i>
<p class="mt-3 text-muted">No products found</p>
</div>

<?php } ?>

</div>
</div>
</section>

<!-- FOOTER -->
<footer class="footer py-4 text-center">
<p>© <?= date("Y") ?> Krrish Jewelry. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
