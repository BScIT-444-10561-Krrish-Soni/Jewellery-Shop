<?php
session_start();
include "../includes/db.php";

$msg = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if(mysqli_num_rows($q) == 1){
        $admin = mysqli_fetch_assoc($q);

        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $msg = "Invalid login details";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="col-md-4 mx-auto card p-4">
<h4 class="mb-3">Admin Login</h4>

<form method="post">
<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

<button class="btn btn-dark w-100" name="login">Login</button>
</form>

<p class="text-danger mt-2"><?= $msg ?></p>
<a href="signup.php">Create admin account</a>
</div>
</div>

</body>
</html>
