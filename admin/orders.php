<?php
include "auth_check.php";
include "../includes/db.php";

/* ================= UPDATE ORDER STATUS ================= */
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status   = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn,"
        UPDATE orders SET status='$status' WHERE id=$order_id
    ");
}

/* ================= FETCH ORDERS ================= */
$orders = mysqli_query($conn,"
    SELECT o.*, u.name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
");

/* ================= DASHBOARD COUNTS ================= */
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM orders"))['c'];
$pending     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM orders WHERE status='Pending'"))['c'];
$delivered   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM orders WHERE status='Delivered'"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Orders | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f4f6f9}

.stat-card{
  background:#fff;
  border-radius:16px;
  padding:20px;
}
.stat-icon{
  width:48px;height:48px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:20px;
  color:#fff;
}
.table thead th{font-size:13px;text-transform:uppercase;color:#777}
.order-row:hover{background:#fafafa}
.badge{padding:6px 12px;font-size:12px}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container-fluid px-4">
<span class="navbar-brand fw-bold">Admin Panel</span>
<div class="ms-auto">
<a href="dashboard.php" class="btn btn-outline-dark btn-sm me-2">Dashboard</a>
<a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container-fluid px-4 py-4">

<h4 class="mb-4">Customer Orders</h4>

<!-- STATS -->
<div class="row g-3 mb-4">
<div class="col-md-4">
<div class="stat-card shadow-sm d-flex justify-content-between align-items-center">
<div>
<div class="text-muted small">Total Orders</div>
<h4><?= $totalOrders ?></h4>
</div>
<div class="stat-icon bg-dark">
<i class="bi bi-bag"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="stat-card shadow-sm d-flex justify-content-between align-items-center">
<div>
<div class="text-muted small">Pending Orders</div>
<h4><?= $pending ?></h4>
</div>
<div class="stat-icon bg-warning">
<i class="bi bi-hourglass-split"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="stat-card shadow-sm d-flex justify-content-between align-items-center">
<div>
<div class="text-muted small">Delivered</div>
<h4><?= $delivered ?></h4>
</div>
<div class="stat-icon bg-success">
<i class="bi bi-check-circle"></i>
</div>
</div>
</div>
</div>

<!-- ORDERS TABLE -->
<div class="card shadow-sm">
<div class="card-body">

<table class="table align-middle">
<thead>
<tr>
<th>#Order</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Update Status</th>
</tr>
</thead>

<tbody>
<?php while($row=mysqli_fetch_assoc($orders)){ ?>
<tr class="order-row">

<td class="fw-semibold">#<?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['name']) ?></td>

<td class="fw-semibold text-success">
₹<?= number_format($row['total']) ?>
</td>

<td>
<span class="badge 
<?= $row['status']=='Pending'?'bg-warning':
   ($row['status']=='Processing'?'bg-info':
   ($row['status']=='Shipped'?'bg-primary':
   ($row['status']=='Delivered'?'bg-success':'bg-danger'))) ?>">
<?= $row['status'] ?>
</span>
</td>

<td>
<form method="post" class="d-flex gap-2">
<input type="hidden" name="order_id" value="<?= $row['id'] ?>">

<select name="status" class="form-select form-select-sm" required>
<?php
$statuses=['Pending','Processing','Shipped','Delivered','Cancelled'];
foreach($statuses as $st){
    $sel = ($row['status']==$st)?'selected':'';
    echo "<option value='$st' $sel>$st</option>";
}
?>
</select>

<button name="update_status" class="btn btn-sm btn-dark">
<i class="bi bi-arrow-repeat"></i>
</button>
</form>
</td>

</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
