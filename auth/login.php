<?php
include "../includes/db.php";
session_start();

$msg = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass  = $_POST['password'];

    $res = mysqli_query($conn,"
        SELECT * FROM users 
        WHERE email='$email' 
        LIMIT 1
    ");

    if(mysqli_num_rows($res) == 1){
        $row = mysqli_fetch_assoc($res);

        /* BLOCKED USER CHECK */
        if(isset($row['status']) && $row['status'] == 0){
            $msg = "Your account has been blocked by admin.";
        }
        /* PASSWORD CHECK */
        elseif(password_verify($pass,$row['password'])){
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            header("Location: ../index.php");
            exit;
        } 
        else {
            $msg = "Invalid password";
        }
    } 
    else {
        $msg = "Account not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login | Krrish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow-sm p-4">
<h4 class="mb-3 text-center">Login</h4>

<?php if($msg){ ?>
<div class="alert alert-danger text-center"><?= htmlspecialchars($msg) ?></div>
<?php } ?>

<form method="post">
<input 
  class="form-control mb-3" 
  name="email" 
  type="email" 
  placeholder="Email" 
  required
>

<input 
  class="form-control mb-3" 
  name="password" 
  type="password" 
  placeholder="Password" 
  required
>

<button class="btn btn-dark w-100" name="login">
Login
</button>
</form>

<p class="text-center mt-3">
New user?
<a href="signup.php">Create account</a>
</p>

</div>
</div>
</div>
</div>

</body>
</html>
