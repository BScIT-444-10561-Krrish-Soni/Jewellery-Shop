<?php
include "auth_check.php";
include "../includes/db.php";

$uid = intval($_GET['user_id']);

$orders = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE user_id=$uid 
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 15px; }
    .table th, .table td { vertical-align: middle; }
</style>
</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">User Orders</h2>
        <a href="users.php" class="btn btn-outline-primary">← Back to Dashboard</a>
    </div>

    <?php if(mysqli_num_rows($orders) > 0): ?>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($o = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td>₹<?= number_format($o['total'], 2) ?></td>
                            <td>
                                <?php
                                    $status = strtolower($o['status']);
                                    $badge = "secondary";
                                    if($status == 'pending') $badge = "warning";
                                    elseif($status == 'completed') $badge = "success";
                                    elseif($status == 'cancelled') $badge = "danger";
                                ?>
                                <span class="badge bg-<?= $badge ?> text-uppercase"><?= $o['status'] ?></span>
                            </td>
                            <td><?= date("d M Y, h:i A", strtotime($o['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div class="alert alert-info text-center shadow-sm">
            No orders found for this user.
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
