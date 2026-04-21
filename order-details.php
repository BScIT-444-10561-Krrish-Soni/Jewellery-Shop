<?php
session_start();
include "includes/db.php";

/* ================= LOGIN PROTECTION ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* ================= FETCH ORDER ================= */
$order = mysqli_query($conn,"
    SELECT * FROM orders 
    WHERE id=$order_id AND user_id=$user_id
");

if(mysqli_num_rows($order) != 1){
    header("Location: orders.php");
    exit;
}

$o = mysqli_fetch_assoc($order);

/* STATUS MAP */
$steps = ['Pending','Processing','Shipped','Delivered'];
$currentStep = array_search($o['status'],$steps);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Tracking | Krrish Jewelry</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">

<style>
:root{--gold:#c6a44a}
body{font-family:Poppins;background:#f5f6f8}
h2,h5{font-family:'Playfair Display'}

.track-box{
  background:#fff;
  border-radius:22px;
  padding:40px;
}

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
  position:relative;
  width:25%;
  z-index:1;
}
.step .circle{
  width:45px;
  height:45px;
  border-radius:50%;
  background:#e9ecef;
  margin:0 auto;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  transition:.4s;
}
.step.active .circle{
  background:var(--gold);
  color:#fff;
  animation:pulse 1.2s infinite;
}
.step.completed .circle{
  background:#198754;
  color:#fff;
}
.step p{
  margin-top:10px;
  font-size:14px;
}

@keyframes pulse{
  0%{box-shadow:0 0 0 0 rgba(198,164,74,.6)}
  70%{box-shadow:0 0 0 15px rgba(198,164,74,0)}
  100%{box-shadow:0 0 0 0 rgba(198,164,74,0)}
}

/* MOBILE */
@media(max-width:768px){
.timeline{
  flex-direction:column;
}
.timeline::before{
  left:22px;
  top:0;
  bottom:0;
  width:4px;
  height:100%;
}
.step{
  display:flex;
  gap:15px;
  align-items:center;
  width:100%;
  margin-bottom:25px;
}
.step p{margin:0}
}
</style>
</head>

<body>

<nav class="navbar bg-white shadow-sm">
<div class="container">
<a href="orders.php" class="btn btn-outline-dark btn-sm">
<i class="bi bi-arrow-left"></i> Back
</a>
</div>
</nav>

<div class="container py-5">

<div class="track-box shadow-sm">

<h2 class="mb-1">Order #<?= $o['id'] ?></h2>
<p class="text-muted">Placed on <?= date("d M Y", strtotime($o['created_at'])) ?></p>

<hr>

<div class="row mb-4">
<div class="col-md-6">
<div class="small text-muted">Total Amount</div>
<h5 class="text-gold">₹<?= number_format($o['total']) ?></h5>
</div>
<div class="col-md-6 text-md-end">
<span class="badge bg-success px-3 py-2"><?= $o['status'] ?></span>
</div>
</div>

<!-- TIMELINE -->
<div class="timeline">

<?php foreach($steps as $index=>$label){ 
$class = '';
if($index < $currentStep) $class='completed';
elseif($index == $currentStep) $class='active';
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
