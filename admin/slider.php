<?php
session_start();
include "../includes/db.php";

/* ================= IMAGE RESIZE FUNCTION (SAFE) ================= */
function resizeSliderImage($source, $destination, $maxWidth = 1920, $maxHeight = 900){

    if (!extension_loaded('gd')) {
        move_uploaded_file($source, $destination);
        return true;
    }

    $info = getimagesize($source);
    if (!$info) return false;

    [$width, $height, $type] = $info;

    $ratio = max($maxWidth / $width, $maxHeight / $height);
    $newWidth  = ceil($width * $ratio);
    $newHeight = ceil($height * $ratio);

    $x = ($newWidth - $maxWidth) / 2;
    $y = ($newHeight - $maxHeight) / 2;

    switch ($type) {
        case IMAGETYPE_JPEG: $src = imagecreatefromjpeg($source); break;
        case IMAGETYPE_PNG:  $src = imagecreatefrompng($source); break;
        case IMAGETYPE_WEBP: $src = imagecreatefromwebp($source); break;
        default:
            move_uploaded_file($source, $destination);
            return true;
    }

    $tmp = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    $final = imagecreatetruecolor($maxWidth, $maxHeight);
    imagecopy($final, $tmp, 0, 0, $x, $y, $maxWidth, $maxHeight);

    imagejpeg($final, $destination, 85);

    imagedestroy($src);
    imagedestroy($tmp);
    imagedestroy($final);
    return true;
}

/* ================= ADD / UPDATE SLIDER ================= */
if (isset($_POST['save'])) {

    $id       = $_POST['id'] ?? '';
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    $greet    = $_POST['greeting'];

    $imgSql  = "";
    $imgName = "";

    if (!empty($_FILES['image']['name'])) {

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $allowed)) {
            $imgName = "slider_" . time() . "." . $ext;
            $dest = "../assets/images/slider/" . $imgName;

            resizeSliderImage($_FILES['image']['tmp_name'], $dest);
            $imgSql = ", image='$imgName'";
        }
    }

    if ($id) {
        mysqli_query($conn, "
            UPDATE sliders SET 
            title='$title',
            subtitle='$subtitle',
            greeting='$greet'
            $imgSql
            WHERE id=$id
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO sliders(title,subtitle,image,greeting,status,sort_order)
            VALUES('$title','$subtitle','$imgName','$greet',1,0)
        ");
    }

    header("Location: slider.php");
    exit;
}

/* ================= DELETE SLIDER ================= */
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $res = mysqli_query($conn, "SELECT image FROM sliders WHERE id=$id");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if (!empty($row['image'])) {
            $path = "../assets/images/slider/" . $row['image'];
            if (file_exists($path)) unlink($path);
        }
    }

    mysqli_query($conn, "DELETE FROM sliders WHERE id=$id");
    header("Location: slider.php");
    exit;
}

/* ================= REORDER ================= */
if (isset($_POST['order'])) {
    foreach ($_POST['order'] as $i => $id) {
        mysqli_query($conn, "UPDATE sliders SET sort_order=$i WHERE id=$id");
    }
    exit;
}

/* ================= FETCH SLIDERS ================= */
$sliders = mysqli_query($conn, "
    SELECT * FROM sliders 
    ORDER BY sort_order ASC, id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Sliders | Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}
.card{
    border-radius:15px;
}
.table thead th{
    background:#343a40;
    color:#fff;
}
.table tbody tr:hover{
    background:#f1f3f5;
}
.drag{
    cursor:grab;
    font-size:20px;
}
img.preview{
    height:120px;
    border-radius:12px;
    border:1px solid #ddd;
}
.page-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
</style>
</head>

<body>

<div class="container py-5">

<!-- PAGE HEADER -->
<div class="page-title mb-4">
    <h3 class="text-dark">
        <i class="bi bi-images"></i> Homepage Slider Manager
    </h3>

    <a href="dashboard.php" class="btn btn-dark">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
</div>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-body">

<h5 class="mb-3"><i class="bi bi-plus-circle"></i> Add / Edit Slider</h5>

<form method="post" enctype="multipart/form-data">
<input type="hidden" name="id" id="sid">

<div class="row g-3">

<div class="col-md-4">
<label class="form-label">Title</label>
<input class="form-control" name="title" id="stitle" required>
</div>

<div class="col-md-4">
<label class="form-label">Subtitle</label>
<input class="form-control" name="subtitle" id="ssub">
</div>

<div class="col-md-4">
<label class="form-label">Greeting Time</label>
<select class="form-select" name="greeting" id="sgreet">
<option value="all">All Time</option>
<option value="morning">Morning</option>
<option value="afternoon">Afternoon</option>
<option value="evening">Evening</option>
<option value="night">Night</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Slider Image</label>
<input type="file" name="image" class="form-control" onchange="preview(this)">
</div>

<div class="col-md-6 d-flex align-items-end">
<img id="preview" class="preview d-none">
</div>

<div class="col-md-12">
<button class="btn btn-dark px-4" name="save">
<i class="bi bi-save"></i> Save Slider
</button>
</div>

</div>
</form>

</div>
</div>

<!-- SLIDER LIST -->
<div class="card shadow-sm">
<div class="card-body">

<h5 class="mb-3"><i class="bi bi-list-task"></i> Slider List</h5>

<table class="table table-hover align-middle mb-0">
<thead>
<tr>
<th width="40"></th>
<th>Image</th>
<th>Title</th>
<th>Greeting</th>
<th width="180">Action</th>
</tr>
</thead>

<tbody id="sortable">
<?php while($s = mysqli_fetch_assoc($sliders)){ ?>
<tr data-id="<?= $s['id'] ?>">
<td class="drag text-muted"><i class="bi bi-grip-vertical"></i></td>

<td>
<?php if($s['image']){ ?>
<img src="../assets/images/slider/<?= htmlspecialchars($s['image']) ?>" height="60" class="rounded">
<?php } ?>
</td>

<td><?= htmlspecialchars($s['title']) ?></td>

<td>
<span class="badge bg-secondary">
<?= ucfirst($s['greeting']) ?>
</span>
</td>

<td class="d-flex gap-2">
<button class="btn btn-sm btn-warning"
onclick='edit(<?= json_encode($s) ?>)'>
<i class="bi bi-pencil"></i> Edit
</button>

<a href="?delete=<?= $s['id'] ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Delete slider?')">
<i class="bi bi-trash"></i> Delete
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

</div>

<script>
function preview(input){
    let img = document.getElementById("preview");
    img.src = URL.createObjectURL(input.files[0]);
    img.classList.remove("d-none");
}

function edit(s){
    sid.value = s.id;
    stitle.value = s.title;
    ssub.value = s.subtitle;
    sgreet.value = s.greeting;
}

Sortable.create(sortable,{
    animation:150,
    onEnd:()=>{
        let order=[];
        document.querySelectorAll("#sortable tr").forEach(tr=>{
            order.push(tr.dataset.id);
        });
        fetch("slider.php",{
            method:"POST",
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:"order[]="+order.join("&order[]=")
        });
    }
});
</script>

</body>
</html>
