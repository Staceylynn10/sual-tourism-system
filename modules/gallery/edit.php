<?php

include "../../includes/session.php";
include "../../includes/db.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$query = "
SELECT *
FROM gallery
WHERE gallery_id='$id'
";

$result = mysqli_query(
    $conn,
    $query
);

if(!$result || mysqli_num_rows($result) == 0){
    header("Location: index.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

$galleryImages = mysqli_query(
    $conn,
    "
    SELECT *
    FROM gallery_images
    WHERE gallery_id='$id'
    ORDER BY image_id ASC
    "
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Gallery</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

<style>

.gallery-image-card{
    position:relative;
}

.gallery-image-card img{
    width:220px;
    height:140px;
    object-fit:cover;
    border-radius:12px;
    border:2px solid #ddd;
}

</style>

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow border-0">

<div class="card-header bg-warning py-3">

<h3 class="mb-0">

✏️ Edit Gallery

</h3>

</div>

<div class="card-body">

<form
action="update.php"
method="POST"
enctype="multipart/form-data"
id="galleryForm">

<input
type="hidden"
name="gallery_id"
value="<?php echo htmlspecialchars($row['gallery_id']); ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">

Image Title

</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($row['title']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">

Category

</label>

<select
name="category"
class="form-select"
required>

<option
value="Tourist Spot"
<?php
if($row['category']=="Tourist Spot")
echo "selected";
?>>

Tourist Spot

</option>

<option
value="Event"
<?php
if($row['category']=="Event")
echo "selected";
?>>

Event

</option>

<option
value="Beach"
<?php
if($row['category']=="Beach")
echo "selected";
?>>

Beach

</option>

<option
value="Festival"
<?php
if($row['category']=="Festival")
echo "selected";
?>>

Festival

</option>

<option
value="Food"
<?php
if($row['category']=="Food")
echo "selected";
?>>

Food

</option>

<option
value="Nature"
<?php
if($row['category']=="Nature")
echo "selected";
?>>

Nature

</option>

<option
value="Others"
<?php
if($row['category']=="Others")
echo "selected";
?>>

Others

</option>

</select>

</div>

<div class="col-12 mb-3">

<label class="form-label fw-semibold">

Description

</label>

<textarea
name="description"
class="form-control"
rows="5"
required><?php echo htmlspecialchars($row['description']); ?></textarea>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">

Status

</label>

<select
name="status"
class="form-select">

<option
value="Open"
<?php
if($row['status']=="Open")
echo "selected";
?>>

Open

</option>

<option
value="Hidden"
<?php
if($row['status']=="Hidden")
echo "selected";
?>>

Hidden

</option>

</select>

</div>

</div>

<hr class="my-4">

<h4 class="fw-bold mb-3">

🖼 Gallery Images

</h4>

<div class="row mb-4">

<?php

if(
    $galleryImages &&
    mysqli_num_rows($galleryImages) > 0
){

while(
    $img = mysqli_fetch_assoc($galleryImages)
){

?>

<div class="col-md-3 mb-4 text-center">

<div class="gallery-image-card">

<img
src="../../uploads/<?php echo htmlspecialchars($img['image']); ?>"
class="img-fluid shadow">

</div>

<a
href="delete_image.php?id=<?php echo $img['image_id']; ?>&gallery=<?php echo $row['gallery_id']; ?>"
class="btn btn-danger btn-sm mt-2"
onclick="return confirm('Delete this image?');">

🗑 Delete

</a>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-secondary">

No gallery images uploaded yet.

</div>

</div>

<?php

}

?>

</div>

<div class="mb-4">

<label class="form-label fw-semibold">

Add More Gallery Images

</label>

<input
type="file"
name="images[]"
id="galleryImages"
class="form-control"
accept="image/*"
multiple>

<small class="d-block text-muted mt-2">

Select as many images as you want.

</small>

<div
id="imageCount"
class="text-muted mt-2">

No new images selected.

</div>

</div>

<div
id="previewContainer"
class="d-flex flex-wrap gap-3 mb-4">

</div>

<div class="d-flex gap-2">

<button
type="submit"
name="update"
class="btn btn-success rounded-pill px-4">

💾 Update Gallery

</button>

<a
href="index.php"
class="btn btn-secondary rounded-pill px-4">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</div>

<script>

const galleryImages =
document.getElementById("galleryImages");

const previewContainer =
document.getElementById("previewContainer");

const imageCount =
document.getElementById("imageCount");

galleryImages.addEventListener(
"change",
function(){

previewContainer.innerHTML = "";

const files = this.files;

if(files.length === 0){

imageCount.textContent =
"No new images selected.";

imageCount.className =
"text-muted mt-2";

return;

}

imageCount.textContent =
files.length +
(
files.length === 1
? " new image selected."
: " new images selected."
);

imageCount.className =
"text-success mt-2";

Array.from(files).forEach(
function(file){

const reader =
new FileReader();

reader.onload =
function(e){

const wrapper =
document.createElement("div");

wrapper.style.width =
"220px";

const img =
document.createElement("img");

img.src =
e.target.result;

img.style.width =
"220px";

img.style.height =
"140px";

img.style.objectFit =
"cover";

img.style.borderRadius =
"12px";

img.style.border =
"2px solid #ddd";

wrapper.appendChild(img);

previewContainer.appendChild(
wrapper
);

};

reader.readAsDataURL(file);

}
);

}
);

</script>

</body>

</html>
