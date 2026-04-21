<?php
session_start();
include "includes/db.php";

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$uid = $_SESSION['user_id'];

// Check if address is selected
if(!isset($_POST['address_id'])){
    die("Please select a delivery address.");
}

$address_id = intval($_POST['address_id']); // selected delivery address

// Fetch cart items
$cart = mysqli_query($conn, "
    SELECT c.*, p.price
    FROM cart c 
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $uid
");

if(mysqli_num_rows($cart) == 0){
    die("Your cart is empty.");
}

// Calculate total
$total = 0;
$cart_items = [];
while($c = mysqli_fetch_assoc($cart)){
    $subtotal = $c['price'] * $c['quantity'];
    $total += $subtotal;
    $cart_items[] = $c; // store cart for later
}

// Insert order into orders table (without payment_id)
$now = date("Y-m-d H:i:s");
$stmt = mysqli_prepare($conn, "
    INSERT INTO orders(user_id, total, status, created_at, address_id) 
    VALUES (?, ?, ?, ?, ?)
");
$status = 'Pending'; // Cash on Delivery pending
mysqli_stmt_bind_param($stmt, "idssi", $uid, $total, $status, $now, $address_id);
mysqli_stmt_execute($stmt);
$order_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// Insert items into order_items table
$stmt_item = mysqli_prepare($conn, "INSERT INTO order_items(order_id, product_id, price, quantity) VALUES (?, ?, ?, ?)");
foreach($cart_items as $item){
    mysqli_stmt_bind_param($stmt_item, "iidi", $order_id, $item['product_id'], $item['price'], $item['quantity']);
    mysqli_stmt_execute($stmt_item);
}
mysqli_stmt_close($stmt_item);

// Clear user cart
$stmt_del = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id=?");
mysqli_stmt_bind_param($stmt_del, "i", $uid);
mysqli_stmt_execute($stmt_del);
mysqli_stmt_close($stmt_del);

// Store order ID for confirmation page
$_SESSION['order_id'] = $order_id;

// Redirect to order confirmation page
header("Location: order-success.php");
exit;
?>
