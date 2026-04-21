<?php
include "../includes/db.php";

$msg = "";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM admins WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $msg = "Email already exists";
    } else {
        mysqli_query($conn,
            "INSERT INTO admins(name,email,password) 
             VALUES('$name','$email','$password')"
        );
        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Signup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="col-md-4 mx-auto card p-4">
<h4 class="mb-3">Admin Signup</h4>

<form method="post">
<input class="form-control mb-3" name="name" placeholder="Name" required>
<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

<button class="btn btn-dark w-100" name="register">Register</button>
</form>

<p class="text-danger mt-2"><?= $msg ?></p>
<a href="login.php">Already have an account?</a>
</div>
</div>

</body>
</html>
