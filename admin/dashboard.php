<?php
include "auth_check.php";
include "../includes/db.php";

/* ======================
   REAL DASHBOARD STATS
====================== */

// Total Products
$totalProducts = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM products")
)['total'] ?? 0;

// Total Orders
$totalOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM orders")
)['total'] ?? 0;

// Total Users
$totalUsers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM users")
)['total'] ?? 0;

// Total Revenue (Exclude Cancelled)
$totalRevenue = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(total) revenue 
        FROM orders 
        WHERE status != 'Cancelled'
    ")
)['revenue'] ?? 0;

/* ======================
   RECENT ORDERS
====================== */
$recentOrders = mysqli_query($conn,"
    SELECT o.id, o.total, o.status, u.name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
    LIMIT 6
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f4f6f9}

/* SIDEBAR */
.sidebar{
  width:260px;
  height:100vh;
  position:fixed;
  background:#111;
  color:#fff;
}
.sidebar h3{
  font-family:'Playfair Display';
  padding:22px;
  border-bottom:1px solid #222;
}
.sidebar a{
  display:flex;
  align-items:center;
  gap:10px;
  padding:12px 22px;
  color:#bbb;
  text-decoration:none;
  transition:.3s;
}
.sidebar a:hover,
.sidebar a.active{
  background:var(--gold);
  color:#fff;
}

/* MAIN */
.main{
  margin-left:260px;
  padding:28px;
}

/* HEADER */
.header{
  background:#fff;
  padding:16px 22px;
  border-radius:16px;
  box-shadow:0 8px 30px rgba(0,0,0,.08);
}

/* STATS */
.stat-card{
  border:none;
  border-radius:18px;
  padding:22px;
  transition:.3s;
}
.stat-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 40px rgba(0,0,0,.12);
}
.stat-icon{
  width:52px;
  height:52px;
  border-radius:50%;
  background:#f8f9fa;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:24px;
  color:var(--gold);
}

/* TABLE */
.table thead th{
  font-size:13px;
  text-transform:uppercase;
  color:#777;
}
.order-row:hover{background:#fafafa}

/* BADGES */
.badge{
  padding:6px 12px;
  font-size:12px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h3>Krrish Admin</h3>
  <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="products.php"><i class="bi bi-gem"></i> Products</a>
  <a href="orders.php"><i class="bi bi-cart-check"></i> Orders</a>
  <a href="orderlist.php"><i class="bi bi-cart-check"></i> Order List</a>
  <a href="order-details.php"><i class="bi bi-card-list"></i> Order Details</a>
  <a href="users.php"><i class="bi bi-people"></i> Users</a>
  <a href="slider.php"><i class="bi bi-images"></i> Sliders</a>
  <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="mb-0" style="font-family:Playfair Display">Dashboard</h4>
    <small class="text-muted"><?= date("l, d M Y") ?></small>
  </div>
  <div class="d-flex align-items-center gap-2">
    <i class="bi bi-person-circle fs-4"></i>
    <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
  </div>
</div>

<!-- STATS -->
<div class="row g-4 mb-4">

<div class="col-md-3">
<div class="card stat-card">
<div class="d-flex justify-content-between align-items-center">
<div>
<small class="text-muted">Products</small>
<h4><?= $totalProducts ?></h4>
</div>
<div class="stat-icon"><i class="bi bi-gem"></i></div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card stat-card">
<div class="d-flex justify-content-between align-items-center">
<div>
<small class="text-muted">Orders</small>
<h4><?= $totalOrders ?></h4>
</div>
<div class="stat-icon"><i class="bi bi-cart-check"></i></div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card stat-card">
<div class="d-flex justify-content-between align-items-center">
<div>
<small class="text-muted">Users</small>
<h4><?= $totalUsers ?></h4>
</div>
<div class="stat-icon"><i class="bi bi-people"></i></div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card stat-card">
<div class="d-flex justify-content-between align-items-center">
<div>
<small class="text-muted">Revenue</small>
<h4>₹<?= number_format($totalRevenue) ?></h4>
</div>
<div class="stat-icon"><i class="bi bi-currency-rupee"></i></div>
</div>
</div>
</div>

</div>

<!-- RECENT ORDERS -->
<div class="card shadow-sm border-0">
<div class="card-body">
<h5 class="mb-3">Recent Orders</h5>

<table class="table align-middle">
<thead>
<tr>
<th>#Order</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
</tr>
</thead>

<tbody>
<?php while($row=mysqli_fetch_assoc($recentOrders)){ ?>
<tr class="order-row">
<td class="fw-semibold">#<?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td class="fw-semibold">₹<?= number_format($row['total']) ?></td>
<td>
<span class="badge 
<?= $row['status']=='Pending'?'bg-warning':
   ($row['status']=='Processing'?'bg-info':
   ($row['status']=='Shipped'?'bg-primary':
   ($row['status']=='Delivered'?'bg-success':'bg-danger'))) ?>">
<?= $row['status'] ?>
</span>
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
