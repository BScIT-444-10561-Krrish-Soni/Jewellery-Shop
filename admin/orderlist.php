<?php
include "auth_check.php";
include "../includes/db.php";

/* ======================
   SEARCH & FILTER
====================== */
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$where = "WHERE 1";
if ($search) {
    $search = mysqli_real_escape_string($conn, $search);
    $where .= " AND (u.name LIKE '%$search%' OR o.id LIKE '%$search%')";
}
if ($status) {
    $where .= " AND o.status='$status'";
}

/* ======================
   FETCH ORDERS
====================== */
$orders = mysqli_query($conn, "
    SELECT o.id, o.total, o.status, o.created_at, u.name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    $where
    ORDER BY o.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Orders | Admin</title>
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

/* TABLE */
.table thead th{
  font-size:13px;
  text-transform:uppercase;
  color:#777;
}
.order-row:hover{background:#fafafa}

.badge{padding:6px 12px;font-size:12px}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h3>Krrish Admin</h3>
  <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="products.php"><i class="bi bi-gem"></i> Products</a>
  <a href="orderlist.php" class="active"><i class="bi bi-cart-check"></i> Orders</a>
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
    <h4 class="mb-0" style="font-family:Playfair Display">Orders</h4>
    <small class="text-muted">Manage customer orders</small>
  </div>
  <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
</div>

<!-- FILTER -->
<div class="card mb-4 border-0 shadow-sm">
<div class="card-body">
<form class="row g-3" method="get">

<div class="col-md-4">
<input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
class="form-control" placeholder="Search order ID or customer">
</div>

<div class="col-md-3">
<select name="status" class="form-select">
<option value="">All Status</option>
<?php
$statuses = ['Pending','Processing','Shipped','Delivered','Cancelled'];
foreach($statuses as $s){
  $sel = $status==$s?'selected':'';
  echo "<option $sel>$s</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<button class="btn btn-dark px-4">
<i class="bi bi-search"></i> Filter
</button>
</div>

</form>
</div>
</div>

<!-- ORDERS TABLE -->
<div class="card shadow-sm border-0">
<div class="card-body">

<table class="table align-middle mb-0">
<thead>
<tr>
<th>#Order</th>
<th>Customer</th>
<th>Date</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while($o=mysqli_fetch_assoc($orders)){ ?>
<tr class="order-row">
<td class="fw-semibold">#<?= $o['id'] ?></td>
<td><?= htmlspecialchars($o['name']) ?></td>
<td><?= date("d M Y", strtotime($o['created_at'])) ?></td>
<td class="fw-semibold">₹<?= number_format($o['total']) ?></td>
<td>
<span class="badge 
<?= $o['status']=='Pending'?'bg-warning':
   ($o['status']=='Processing'?'bg-info':
   ($o['status']=='Shipped'?'bg-primary':
   ($o['status']=='Delivered'?'bg-success':'bg-danger'))) ?>">
<?= $o['status'] ?>
</span>
</td>
<td>
<a href="order-details.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-dark">
<i class="bi bi-eye"></i> View
</a>
</td>
</tr>
<?php } ?>

<?php if(mysqli_num_rows($orders)==0){ ?>
<tr>
<td colspan="6" class="text-center text-muted py-4">
No orders found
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
