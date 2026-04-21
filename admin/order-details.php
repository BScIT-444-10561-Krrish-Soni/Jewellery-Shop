<?php
include "auth_check.php";
include "../includes/db.php";

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* ================= FETCH ORDER ================= */
$order = mysqli_query($conn,"
    SELECT o.*, u.name, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = $order_id
");

if(mysqli_num_rows($order) != 1){
    header("Location: orders.php");
    exit;
}

$o = mysqli_fetch_assoc($order);

/* STATUS STEPS */
$steps = ['Pending','Processing','Shipped','Delivered'];
$currentStep = array_search($o['status'], $steps);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Details | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f4f6f9}

.card-box{
  background:#fff;
  border-radius:18px;
  padding:25px;
}

/* TIMELINE */
.timeline{
  display:flex;
  justify-content:space-between;
  position:relative;
  margin-top:40px;
}
.timeline::before{
  content:"";
  position:absolute;
  top:22px;
  left:0;
  right:0;
  height:4px;
  background:#e9ecef;
}
.step{
  text-align:center;
  width:25%;
  position:relative;
  z-index:1;
}
.step .circle{
  width:46px;height:46px;
  border-radius:50%;
  background:#e9ecef;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  margin:auto;
  transition:.3s;
}
.step.completed .circle{
  background:#198754;color:#fff;
}
.step.active .circle{
  background:var(--gold);color:#fff;
  animation:pulse 1.2s infinite;
}
.step p{margin-top:10px;font-size:14px}

@keyframes pulse{
  0%{box-shadow:0 0 0 0 rgba(198,164,74,.5)}
  70%{box-shadow:0 0 0 15px rgba(198,164,74,0)}
  100%{box-shadow:0 0 0 0 rgba(198,164,74,0)}
}

/* MOBILE */
@media(max-width:768px){
.timeline{flex-direction:column}
.timeline::before{
  left:23px;top:0;bottom:0;width:4px;height:100%
}
.step{
  display:flex;
  align-items:center;
  gap:15px;
  width:100%;
  margin-bottom:25px;
}
.step p{margin:0}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<!-- NAVBAR -->
<nav class="navbar bg-white shadow-sm">
  <div class="container-fluid px-4 d-flex justify-content-between">

    <a href="orderlist.php" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-arrow-left"></i> Back
    </a>

    <a href="dashboard.php" class="btn btn-dark btn-sm">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>

  </div>
</nav>


<div class="container-fluid px-4 py-4">

<div class="row g-4">

<!-- ORDER INFO -->
<div class="col-lg-4">
<div class="card-box shadow-sm">

<h5 class="mb-3">Order Info</h5>

<p class="mb-1"><strong>Order ID:</strong> #<?= $o['id'] ?></p>
<p class="mb-1"><strong>Date:</strong> <?= date("d M Y", strtotime($o['created_at'])) ?></p>
<p class="mb-1"><strong>Total:</strong> ₹<?= number_format($o['total']) ?></p>

<hr>

<h6>Customer</h6>
<p class="mb-1"><?= htmlspecialchars($o['name']) ?></p>
<p class="text-muted small"><?= htmlspecialchars($o['email']) ?></p>

</div>
</div>

<!-- TIMELINE -->
<div class="col-lg-8">
<div class="card-box shadow-sm">

<h5 class="mb-3">Order Tracking</h5>

<span class="badge 
<?= $o['status']=='Pending'?'bg-warning':
   ($o['status']=='Processing'?'bg-info':
   ($o['status']=='Shipped'?'bg-primary':
   ($o['status']=='Delivered'?'bg-success':'bg-danger'))) ?>">
<?= $o['status'] ?>
</span>

<div class="timeline">

<?php foreach($steps as $i=>$label){
$class='';
if($i < $currentStep) $class='completed';
elseif($i == $currentStep) $class='active';
?>

<div class="step <?= $class ?>">
<div class="circle">
<i class="bi 
<?= $label=='Pending'?'bi-hourglass-split':
   ($label=='Processing'?'bi-gear':
   ($label=='Shipped'?'bi-truck':'bi-check-circle')) ?>"></i>
</div>
<p><?= $label ?></p>
</div>

<?php } ?>

</div>

</div>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
