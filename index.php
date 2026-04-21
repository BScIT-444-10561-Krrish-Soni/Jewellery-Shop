<?php
session_start();
include "includes/db.php";

/* ================= USER ================= */
$userName = "Guest";
$uid = 0;

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $u = mysqli_query($conn, "SELECT name FROM users WHERE id=$uid");
    $userName = mysqli_fetch_assoc($u)['name'] ?? "User";
}

/* ================= GREETING ================= */
$hour = date("H");
if ($hour < 12) $greet = "Good Morning";
elseif ($hour < 17) $greet = "Good Afternoon";
elseif ($hour < 21) $greet = "Good Evening";
else $greet = "Good Night";

/* ================= SLIDER ================= */
$sliders = mysqli_query($conn,"
    SELECT * FROM sliders 
    ORDER BY sort_order ASC, id DESC
");

/* ================= PRODUCTS ================= */
$products = mysqli_query($conn,"
    SELECT * FROM products 
    WHERE status=1 
    ORDER BY id DESC 
    LIMIT 8
");


/* ================= CART COUNT ================= */
$cartCount = 0;
if ($uid) {

    // Check if 'quantity' column exists
    $check = mysqli_query($conn, "SHOW COLUMNS FROM cart LIKE 'quantity'");

    if (mysqli_num_rows($check) > 0) {
        // If column is 'quantity'
        $c = mysqli_query($conn,"
            SELECT SUM(quantity) AS total 
            FROM cart 
            WHERE user_id=$uid
        ");
    } else {
        // If column is 'qty'
        $c = mysqli_query($conn,"
            SELECT SUM(qty) AS total 
            FROM cart 
            WHERE user_id=$uid
        ");
    }

    $cartCount = mysqli_fetch_assoc($c)['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a;}
body{font-family:Poppins}

/* NAVBAR */
/* NAVBAR UI */
.navbar {
  padding: 12px 0;
}

.nav-link {
  font-weight: 500;
  color: #333 !important;
  position: relative;
}

.nav-link:hover {
  color: var(--gold) !important;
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

.nav-link:hover::after {
  width: 100%;
}

.nav-btn {
  padding: 6px 16px;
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

.nav-user {
  font-weight: 500;
  color: #555;
}


/* HERO */
.hero-slider{margin-top:70px}
.carousel-item{height:100vh}
.hero-img{
    width:100%;
    height:100%;
    object-fit:cover;
    filter:brightness(60%);
}
.carousel-caption{bottom:30%}

/* TYPING */
.typing{
    font-family:'Playfair Display';
    font-size:3rem;
    font-weight:700;
    color:#fff;
}

/* BUTTONS */
.btn-gold{background:var(--gold);color:#fff;border:none}
.btn-gold:hover{background:#b08f3c}

/* PRODUCTS */
.product-card{border:none;transition:.3s}
.product-card:hover{transform:translateY(-8px)}
.product-card img{height:300px;object-fit:cover}
.price{color:var(--gold)}

/* CART */
.cart-btn{
  position:fixed;
  right:20px;
  bottom:20px;
  background:var(--gold);
  color:#fff;
  width:55px;
  height:55px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:22px;
}
.cart-count{
  position:absolute;
  top:-6px;
  right:-6px;
  background:#000;
  color:#fff;
  font-size:12px;
  padding:2px 6px;
  border-radius:50%;
}

/* FOOTER */
.footer{background:#111;color:#bbb}
.footer h5{font-family:'Playfair Display';color:#fff}
.footer a{color:#bbb;text-decoration:none;font-size:14px;display:block;margin-bottom:6px}
.footer a:hover{color:var(--gold)}
.social a{
  width:38px;height:38px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  background:#222;
  border-radius:50%;
  margin-right:6px;
  color:#fff;
}
.social a:hover{background:var(--gold)}
.footer-bottom{border-top:1px solid #222;color:#777;font-size:13px}

@media(max-width:768px){
.carousel-item{height:70vh}
.typing{font-size:1.8rem}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
  <div class="container">

    <a class="navbar-brand fw-bold" href="index.php">
      Krrish <span style="color:var(--gold)">Jewelry</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center gap-3">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="shop.php">Shop</a>
        </li>

        <li class="nav-item">
          <a class="nav-link position-relative" href="cart.php">
            <i class="bi bi-cart fs-5"></i>
            <?php if($cartCount > 0){ ?>
              <span class="badge bg-dark rounded-pill position-absolute top-0 start-100 translate-middle">
                <?= $cartCount ?>
              </span>
            <?php } ?>
          </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="orders.php">Orders</a>
          </li>

        <?php if($uid){ ?>
          <li class="nav-item nav-user">
            Hi, <?= htmlspecialchars($userName) ?>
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


<!-- HERO SLIDER -->
<section class="hero-slider">
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
<div class="carousel-inner">

<?php $i=0; while($s=mysqli_fetch_assoc($sliders)){ ?>
<div class="carousel-item <?= $i==0?'active':'' ?>">
<img src="assets/images/slider/<?= htmlspecialchars($s['image']) ?>" class="hero-img">

<div class="carousel-caption text-center">
<h1 class="typing" data-text="<?= $greet ?>, <?= htmlspecialchars($userName) ?> | <?= htmlspecialchars($s['title']) ?>"></h1>
<p><?= htmlspecialchars($s['subtitle']) ?></p>
<a href="shop.php" class="btn btn-gold btn-lg mt-3">Explore Collection</a>
</div>
</div>
<?php $i++; } ?>

</div>
</div>
</section>

<!-- PRODUCTS -->
<section class="py-5 bg-light">
<div class="container">
<div class="text-center mb-5">
<h2 style="font-family:Playfair Display">Featured Jewelry</h2>
</div>

<div class="row g-4">
<?php while($p=mysqli_fetch_assoc($products)){ ?>
<div class="col-md-3">
<div class="card product-card shadow-sm">
<img src="uploads/products/<?= htmlspecialchars($p['image']) ?>">

<div class="card-body text-center">
<h6><?= htmlspecialchars($p['name']) ?></h6>
<p class="price">₹<?= number_format($p['price']) ?></p>

<?php if($uid){ ?>
<a href="cart.php?add=<?= $p['id'] ?>" 
   class="btn btn-sm btn-gold w-100">
   Add to Cart
</a>
<?php } else { ?>
<a href="auth/login.php" 
   class="btn btn-sm btn-secondary w-100">
   Login to Buy
</a>
<?php } ?>

</div>
</div>
</div>
<?php } ?>
</div>
</div>
</section>

<!-- CART FLOAT -->
<a href="cart.php" class="cart-btn">
<i class="bi bi-cart"></i>
<span class="cart-count"><?= $cartCount ?></span>
</a>

<!-- FOOTER -->
<footer class="footer pt-5">
<div class="container">
<div class="row gy-4">

<div class="col-md-4">
<h5>Krrish Jewelry</h5>
<p>Luxury handcrafted jewelry designed to shine forever.</p>
<div class="social">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
<a href="#"><i class="bi bi-whatsapp"></i></a>
</div>
</div>

<div class="col-md-2">
<h5>Links</h5>
<a href="index.php">Home</a>
<a href="shop.php">Shop</a>
<a href="cart.php">Cart</a>
</div>

<div class="col-md-3">
<h5>Support</h5>
<a href="#">FAQs</a>
<a href="#">Privacy Policy</a>
<a href="#">Terms</a>
</div>

<div class="col-md-3">
<h5>Contact</h5>
<p>Patna, India</p>
<p>+91 98765 43210</p>
<p>support@krrishjewelry.com</p>
</div>

</div>

<div class="footer-bottom text-center py-3 mt-4">
© <?= date("Y") ?> Krrish Jewelry. All Rights Reserved.
</div>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll(".typing").forEach(el=>{
 let text = el.dataset.text, i = 0;
 el.innerHTML = "";
 let t = setInterval(()=>{
  el.innerHTML += text.charAt(i++);
  if(i >= text.length) clearInterval(t);
 },80);
});
</script>

</body>
</html>
