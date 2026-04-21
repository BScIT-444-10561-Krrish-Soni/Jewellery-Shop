<?php
session_start();
include "includes/db.php";

if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit;
}

$id = intval($_GET['id']);

$product = mysqli_query($conn,"
SELECT * FROM products 
WHERE id=$id AND status=1
");

if(mysqli_num_rows($product)==0){
    echo "Product not found";
    exit;
}

$p = mysqli_fetch_assoc($product);

/* ADD TO CART */
if(isset($_POST['add_cart'])){
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit;
    }

    $uid = $_SESSION['user_id'];

    $check = mysqli_query($conn,"
    SELECT * FROM cart 
    WHERE user_id=$uid AND product_id=$id
    ");

    if(mysqli_num_rows($check)>0){
        mysqli_query($conn,"
        UPDATE cart SET quantity=quantity+1 
        WHERE user_id=$uid AND product_id=$id
        ");
    } else {
        mysqli_query($conn,"
        INSERT INTO cart (user_id,product_id,quantity) 
        VALUES ($uid,$id,1)
        ");
    }

    header("Location: cart.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $p['name'] ?> | Krrish Jewelry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.price{color:#c6a44a;font-size:22px}
</style>
</head>

<body class="bg-light">

<div class="container py-5">
<div class="row g-5">

<div class="col-md-5">
<img src="uploads/products/<?= $p['image'] ?>" class="img-fluid rounded">
</div>

<div class="col-md-7">
<h2><?= $p['name'] ?></h2>
<p class="price">₹<?= number_format($p['price']) ?></p>
<p><?= $p['category'] ?></p>

<form method="post">
<button name="add_cart" class="btn btn-dark btn-lg mt-3">
Add to Cart
</button>
</form>
</div>

</div>
</div>

</body>
</html>
