<?php
include "auth_check.php";
include "../includes/db.php";

/* SEARCH */
$search = $_GET['search'] ?? '';

/* PAGINATION */
$limit = 10;
$page  = max(1, intval($_GET['page'] ?? 1));
$start = ($page-1)*$limit;

/* COUNT USERS */
$countQuery = mysqli_query($conn,"
    SELECT COUNT(*) total 
    FROM users 
    WHERE name LIKE '%$search%' OR email LIKE '%$search%'
");
$totalUsers = mysqli_fetch_assoc($countQuery)['total'];
$totalPages = ceil($totalUsers / $limit);

/* FETCH USERS */
$users = mysqli_query($conn,"
    SELECT 
        u.id,
        u.name,
        u.email,
        u.status,
        u.created_at,
        COUNT(o.id) AS total_orders,
        COALESCE(SUM(o.total),0) AS total_spent
    FROM users u
    LEFT JOIN orders o 
        ON u.id = o.user_id 
        AND o.status != 'Cancelled'
    WHERE u.name LIKE '%$search%' OR u.email LIKE '%$search%'
    GROUP BY u.id
    ORDER BY total_spent DESC
    LIMIT $start,$limit
");

/* TOP SPENDERS */
$topUsers = mysqli_query($conn,"
    SELECT u.name, SUM(o.total) spent
    FROM users u
    JOIN orders o ON u.id=o.user_id
    WHERE o.status='Delivered'
    GROUP BY u.id
    ORDER BY spent DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users | Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}
.card {
    border-radius: 15px;
}
.card-header {
    background: linear-gradient(135deg,#343a40,#495057);
    color: #fff;
    font-weight: 600;
    font-size: 1.1rem;
}
.table thead th {
    background: #343a40;
    color: #fff;
}
.table tbody tr:hover {
    background: #f1f3f5;
}
.badge {
    font-size: 0.85rem;
}
.top-spenders {
    background: #fff3e0;
    border-radius: 15px;
}
.top-spenders h6 {
    font-weight: bold;
    color: #6b4c00;
}
.top-spender-item {
    padding: 10px;
    border-radius: 10px;
    transition: transform 0.2s;
}
.top-spender-item:hover {
    transform: translateY(-3px);
    background: #ffe0b2;
}
.page-item.active .page-link {
    background-color: #343a40;
    border-color: #343a40;
}
</style>
</head>
<body>

<div class="container py-5">

<h3 class="mb-4 text-dark d-flex justify-content-between align-items-center">
    <span><i class="bi bi-people-fill"></i> Users Management</span>
    <a href="dashboard.php" class="btn btn-dark">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
</h3>

<!-- SEARCH -->
<form class="mb-4 d-flex" method="get">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
    <button class="btn btn-dark me-2"><i class="bi bi-search"></i> Search</button>
    <a href="users.php" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Clear</a>
</form>

<div class="row g-4">

<!-- USERS TABLE -->
<div class="col-lg-9">
<div class="card shadow-sm">
<div class="card-header">User List</div>
<div class="card-body p-3">

<div class="table-responsive">
<table class="table table-hover table-striped align-middle mb-0">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Orders</th>
<th>Spent</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($u=mysqli_fetch_assoc($users)){ ?>
<tr>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td>
<?php
$status = $u['status'] ? 'Active' : 'Blocked';
$badge = $u['status'] ? 'success' : 'danger';
?>
<span class="badge bg-<?= $badge ?>" data-bs-toggle="tooltip" title="Click to toggle"><?= $status ?></span>
</td>
<td><?= $u['total_orders'] ?></td>
<td>₹<?= number_format($u['total_spent']) ?></td>
<td class="d-flex gap-2">
<a href="user-orders.php?user_id=<?= $u['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-basket-fill"></i> Orders</a>
<a href="user-toggle.php?id=<?= $u['id'] ?>&status=<?= $u['status']?0:1 ?>" class="btn btn-sm <?= $u['status']?'btn-danger':'btn-success' ?>">
<?= $u['status']?'Block':'Unblock' ?></a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<!-- PAGINATION -->
<nav class="mt-3">
<ul class="pagination justify-content-center">
<li class="page-item <?= $page==1?'disabled':'' ?>">
<a class="page-link" href="?page=1&search=<?= $search ?>">« First</a>
</li>
<?php for($i=1;$i<=$totalPages;$i++){ ?>
<li class="page-item <?= $i==$page?'active':'' ?>">
<a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>"><?= $i ?></a>
</li>
<?php } ?>
<li class="page-item <?= $page==$totalPages?'disabled':'' ?>">
<a class="page-link" href="?page=<?= $totalPages ?>&search=<?= $search ?>">Last »</a>
</li>
</ul>
</nav>

</div>
</div>
</div>

<!-- TOP SPENDERS -->
<div class="col-lg-3">
<div class="card shadow-sm top-spenders p-3">
<h6 class="mb-3"><i class="bi bi-cash-stack"></i> Top Spending Users</h6>
<?php while($t=mysqli_fetch_assoc($topUsers)){ ?>
<div class="top-spender-item mb-2 shadow-sm">
<p class="mb-1"><strong><?= htmlspecialchars($t['name']) ?></strong></p>
<p class="mb-0">₹<?= number_format($t['spent']) ?></p>
</div>
<?php } ?>
</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl)
})
</script>
</body>
</html>
