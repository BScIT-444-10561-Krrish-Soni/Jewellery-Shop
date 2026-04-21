<?php
include "auth_check.php";
include "../includes/db.php";

/* =====================
   ADD PRODUCT
===================== */
if(isset($_POST['add_product'])){
    $name     = mysqli_real_escape_string($conn,$_POST['name']);
    $price    = $_POST['price'];
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $status   = $_POST['status'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/products/".$image);

    mysqli_query($conn,"
        INSERT INTO products (name,price,category,image,status)
        VALUES ('$name','$price','$category','$image','$status')
    ");
}

/* =====================
   UPDATE PRODUCT
===================== */
if(isset($_POST['update_product'])){
    $id       = (int)$_POST['id'];
    $name     = mysqli_real_escape_string($conn,$_POST['name']);
    $price    = $_POST['price'];
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $status   = $_POST['status'];

    if($_FILES['image']['name']!=""){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/products/".$image);
        mysqli_query($conn,"
            UPDATE products SET
            name='$name', price='$price', category='$category',
            image='$image', status='$status'
            WHERE id=$id
        ");
    } else {
        mysqli_query($conn,"
            UPDATE products SET
            name='$name', price='$price', category='$category',
            status='$status'
            WHERE id=$id
        ");
    }
}

/* =====================
   DELETE PRODUCT
===================== */
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM products WHERE id=".(int)$_GET['delete']);
    header("Location: products.php");
    exit;
}

/* =====================
   STATUS TOGGLE
===================== */
if(isset($_GET['status'])){
    mysqli_query($conn,"
        UPDATE products SET status=".(int)$_GET['status']." WHERE id=".(int)$_GET['id']
    );
    header("Location: products.php");
    exit;
}

/* =====================
   SEARCH
===================== */
$search = $_GET['search'] ?? '';
$products = mysqli_query($conn,"
    SELECT * FROM products
    WHERE name LIKE '%$search%' OR category LIKE '%$search%'
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{font-family:Poppins;background:#f4f6f9}
.thumb{
  width:60px;height:60px;
  object-fit:cover;border-radius:10px
}
.card{border:none;border-radius:16px}
.table thead th{
  font-size:13px;
  text-transform:uppercase;
  color:#777
}
.product-row:hover{background:#fafafa}
.status-pill{
  padding:6px 14px;
  border-radius:30px;
  font-size:12px;
}
</style>
</head>

<body>

<div class="container-fluid px-4 py-4">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
<h4 class="mb-0">Products</h4>

<div class="d-flex gap-2">
<a href="dashboard.php" class="btn btn-outline-secondary">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModal">
<i class="bi bi-plus-lg"></i> Add Product
</button>
</div>
</div>


<!-- SEARCH -->
<form class="mb-3 d-flex gap-2">
<input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
class="form-control" placeholder="Search product or category">
<button class="btn btn-outline-dark">Search</button>
</form>

<!-- TABLE -->
<div class="card shadow-sm">
<div class="card-body">

<table class="table align-middle">
<thead>
<tr>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row=mysqli_fetch_assoc($products)){ ?>
<tr class="product-row">

<td><img src="../uploads/products/<?= htmlspecialchars($row['image']) ?>" class="thumb"></td>

<td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>

<td><?= htmlspecialchars($row['category']) ?></td>

<td class="fw-semibold">₹<?= number_format($row['price']) ?></td>

<td>
<a href="?id=<?= $row['id'] ?>&status=<?= $row['status']?0:1 ?>"
class="status-pill <?= $row['status']?'bg-success text-white':'bg-danger text-white' ?>">
<?= $row['status']?'Active':'Inactive' ?>
</a>
</td>

<td>
<button class="btn btn-sm btn-outline-warning"
data-bs-toggle="modal" data-bs-target="#edit<?= $row['id'] ?>">
<i class="bi bi-pencil"></i>
</button>

<a href="?delete=<?= $row['id'] ?>"
onclick="return confirm('Delete this product?')"
class="btn btn-sm btn-outline-danger">
<i class="bi bi-trash"></i>
</a>
</td>
</tr>

<!-- EDIT MODAL -->
<div class="modal fade" id="edit<?= $row['id'] ?>">
<div class="modal-dialog modal-dialog-centered">
<form method="post" enctype="multipart/form-data" class="modal-content">
<div class="modal-header">
<h5>Edit Product</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id" value="<?= $row['id'] ?>">

<input class="form-control mb-2" name="name"
value="<?= htmlspecialchars($row['name']) ?>" required>

<input class="form-control mb-2" name="category"
value="<?= htmlspecialchars($row['category']) ?>" required>

<input class="form-control mb-2" name="price"
value="<?= $row['price'] ?>" required>

<select name="status" class="form-select mb-2">
<option value="1" <?= $row['status']?'selected':'' ?>>Active</option>
<option value="0" <?= !$row['status']?'selected':'' ?>>Inactive</option>
</select>

<input type="file" class="form-control" name="image">
</div>

<div class="modal-footer">
<button class="btn btn-dark" name="update_product">Update</button>
</div>
</form>
</div>
</div>

<?php } ?>
</tbody>
</table>

</div>
</div>

</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
<div class="modal-dialog modal-dialog-centered">
<form method="post" enctype="multipart/form-data" class="modal-content">
<div class="modal-header">
<h5>Add Product</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input class="form-control mb-2" name="name" placeholder="Product Name" required>
<input class="form-control mb-2" name="category" placeholder="Category" required>
<input class="form-control mb-2" name="price" placeholder="Price" required>

<select name="status" class="form-select mb-2">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>

<input type="file" class="form-control" name="image" required>
</div>

<div class="modal-footer">
<button class="btn btn-dark" name="add_product">Save Product</button>
</div>
</form>
</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
