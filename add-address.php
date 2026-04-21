<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$uid = $_SESSION['user_id'];
$errors = [];

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $pincode = trim($_POST['pincode']);

    // Basic validation
    if(!$name || !$phone || !$address || !$city || !$state || !$pincode){
        $errors[] = "All fields are required.";
    } elseif(!preg_match('/^\d{10}$/', $phone)){
        $errors[] = "Phone number must be 10 digits.";
    } elseif(!preg_match('/^\d{6}$/', $pincode)){
        $errors[] = "Pincode must be 6 digits.";
    }

    if(empty($errors)){
        // Insert into addresses table
        $stmt = mysqli_prepare($conn, "INSERT INTO addresses(user_id, name, phone, address, city, state, pincode) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issssss", $uid, $name, $phone, $address, $city, $state, $pincode);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Redirect back to checkout
        header("Location: checkout.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add New Address | Krrish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h3 class="mb-4 text-center">📍 Add New Address</h3>

            <?php if(!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach($errors as $err) echo "<div>$err</div>"; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required value="<?= $_POST['name'] ?? '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" required value="<?= $_POST['phone'] ?? '' ?>" maxlength="10">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" required><?= $_POST['address'] ?? '' ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" required value="<?= $_POST['city'] ?? '' ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" required value="<?= $_POST['state'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="pincode" class="form-control" required value="<?= $_POST['pincode'] ?? '' ?>" maxlength="6">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark btn-lg">Save Address</button>
                    <a href="checkout.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
