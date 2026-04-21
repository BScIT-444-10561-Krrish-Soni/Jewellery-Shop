<?php
include "../includes/db.php";
session_start();

$msg = "";

if(isset($_POST['signup'])){
    $name  = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $msg = "Email already registered";
    } else {
        mysqli_query($conn,"INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')");
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['user_name'] = $name;
        header("Location: ../index.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sign Up | Krrish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow-sm p-4">
<h4 class="mb-3 text-center">Create Account</h4>

<?php if($msg){ ?>
<div class="alert alert-danger"><?= $msg ?></div>
<?php } ?>

<form method="post">
<input class="form-control mb-3" name="name" placeholder="Full Name" required>
<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

<button class="btn btn-dark w-100" name="signup">Sign Up</button>
</form>

<p class="text-center mt-3">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>
</div>
</div>
</div>

</body>
</html>
