<?php
session_start();
include "includes/db.php";

/* ================= LOGIN CHECK ================= */
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];

/* ================= ADD TO CART ================= */
if(isset($_GET['add'])){
    $pid = (int)$_GET['add'];

    $check = mysqli_query($conn,"
        SELECT * FROM cart 
        WHERE user_id=$uid AND product_id=$pid
    ");

    if(mysqli_num_rows($check)){
        mysqli_query($conn,"
            UPDATE cart 
            SET quantity = quantity + 1 
            WHERE user_id=$uid AND product_id=$pid
        ");
    } else {
        mysqli_query($conn,"
            INSERT INTO cart(user_id, product_id, quantity)
            VALUES($uid, $pid, 1)
        ");
    }
    header("Location: cart.php");
    exit;
}

/* ================= UPDATE QTY ================= */
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $cid=>$q){
        $cid = (int)$cid;
        $q = max(1, (int)$q);
        mysqli_query($conn,"
            UPDATE cart SET quantity=$q WHERE id=$cid
        ");
    }
}

/* ================= REMOVE ================= */
if(isset($_GET['remove'])){
    $cid = (int)$_GET['remove'];
    mysqli_query($conn,"DELETE FROM cart WHERE id=$cid");
    header("Location: cart.php");
    exit;
}

/* ================= FETCH CART ================= */
$cart = mysqli_query($conn,"
SELECT cart.id AS cid, products.*, cart.quantity
FROM cart 
JOIN products ON cart.product_id = products.id
WHERE cart.user_id=$uid
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{background:#f6f6f6;font-family:Poppins}
h2,h4{font-family:'Playfair Display'}
.price{color:var(--gold);font-weight:600}
.cart-card{background:#fff;border-radius:12px;padding:15px}
.cart-img{width:90px;height:90px;object-fit:cover;border-radius:10px}
.qty-box input{text-align:center}
.summary-box{background:#fff;border-radius:12px}
.remove{color:#dc3545;text-decoration:none;font-size:14px}
.remove:hover{text-decoration:underline}
</style>
</head>

<body>

<div class="container py-5">

<h2 class="mb-4">🛒 My Cart</h2>

<?php if(mysqli_num_rows($cart) > 0){ ?>

<form method="post">
<div class="row g-4">

<!-- CART ITEMS -->
<div class="col-lg-8">

<?php 
$grand = 0;
while($row=mysqli_fetch_assoc($cart)){ 
$itemTotal = $row['price'] * $row['quantity'];
$grand += $itemTotal;
?>

<div class="cart-card mb-3 shadow-sm">
<div class="row align-items-center">

<div class="col-3 col-md-2">
<img src="uploads/products/<?= htmlspecialchars($row['image']) ?>" class="cart-img">
</div>

<div class="col-9 col-md-4">
<h6 class="mb-1"><?= htmlspecialchars($row['name']) ?></h6>
<div class="price">₹<?= number_format($row['price']) ?></div>
</div>

<div class="col-md-3 mt-3 mt-md-0">
<div class="input-group qty-box">
<button type="button" class="btn btn-outline-secondary"
onclick="changeQty(<?= $row['cid'] ?>,-1)">−</button>

<input type="number"
name="qty[<?= $row['cid'] ?>]"
id="qty<?= $row['cid'] ?>"
value="<?= $row['quantity'] ?>"
min="1"
class="form-control">

<button type="button" class="btn btn-outline-secondary"
onclick="changeQty(<?= $row['cid'] ?>,1)">+</button>
</div>
</div>

<div class="col-md-2 mt-3 mt-md-0 price">
₹<?= number_format($itemTotal) ?>
</div>

<div class="col-md-1 mt-3 mt-md-0 text-end">
<a href="?remove=<?= $row['cid'] ?>" class="remove">Remove</a>
</div>

</div>
</div>

<?php } ?>

</div>

<!-- SUMMARY -->
<div class="col-lg-4">
<div class="summary-box p-4 shadow-sm">
<h4 class="mb-3">Order Summary</h4>

<div class="d-flex justify-content-between mb-2">
<span>Subtotal</span>
<span class="price">₹<?= number_format($grand) ?></span>
</div>

<div class="d-flex justify-content-between mb-2">
<span>Delivery</span>
<span class="text-success">Free</span>
</div>

<hr>

<div class="d-flex justify-content-between fs-5 fw-bold">
<span>Total</span>
<span class="price">₹<?= number_format($grand) ?></span>
</div>

<button name="update" class="btn btn-outline-dark w-100 mt-3">
Update Cart
</button>

<a href="checkout.php" class="btn btn-dark w-100 mt-2">
Proceed to Checkout
</a>

<a href="shop.php" class="btn btn-light w-100 mt-2">
Continue Shopping
</a>
</div>
</div>

</div>
</form>

<?php } else { ?>

<!-- EMPTY CART -->
<div class="text-center py-5 bg-white rounded shadow-sm">
<i class="bi bi-cart-x fs-1 text-muted"></i>
<h4 class="mt-3">Your cart is empty</h4>
<p class="text-muted">Looks like you haven’t added anything yet</p>
<a href="shop.php" class="btn btn-dark mt-3">Start Shopping</a>
</div>

<?php } ?>

</div>

<script>
function changeQty(id,val){
 let q=document.getElementById("qty"+id);
 let v=parseInt(q.value)+val;
 if(v<1) v=1;
 q.value=v;
}
</script>

</body>
</html>
