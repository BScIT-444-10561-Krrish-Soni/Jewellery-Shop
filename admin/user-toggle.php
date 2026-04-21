<?php
include "auth_check.php";
include "../includes/db.php";

$id = intval($_GET['id']);
$status = intval($_GET['status']);

mysqli_query($conn,"
    UPDATE users SET status=$status WHERE id=$id
");

header("Location: users.php");
?>