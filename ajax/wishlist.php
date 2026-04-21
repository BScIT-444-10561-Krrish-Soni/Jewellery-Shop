<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'login']); exit;
}

$uid = $_SESSION['user_id'];
$pid = intval($_POST['product_id']);

$check = mysqli_query($conn,"
  SELECT * FROM wishlist WHERE user_id=$uid AND product_id=$pid
");

if(mysqli_num_rows($check)>0){
    mysqli_query($conn,"DELETE FROM wishlist WHERE user_id=$uid AND product_id=$pid");
    echo json_encode(['status'=>'removed']);
}else{
    mysqli_query($conn,"INSERT INTO wishlist(user_id,product_id) VALUES($uid,$pid)");
    echo json_encode(['status'=>'added']);
}
?>