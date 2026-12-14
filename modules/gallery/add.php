```php
<?php

include "../../includes/session.php";
include "../../includes/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Gallery Image</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white py-3">

<h3 class="mb-0">

🖼 Add Gallery Image

</h3>

</div>

<div class="card-body">

<form action="save.php" method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">

Image Title

</label>

<input
type="text"
name="title"
class="form-control"
placeholder="Enter image title"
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

<option value="">Select Category</option>

<option>Tourist Spot</option>

<option>Event</option>

<option>Beach</option>

<option>Festival</option>

<option>Food</option>

<option>Nature</option>

<option>Others</option>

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
placeholder="Enter image description..."
required></textarea>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">

Status

</label>

<select
name="status"
class="form-select">

<option value="Open">

Open

</option>

<option value="Hidden">

Hidden

</option>

</select>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">

Gallery Images

</label>

<input
type="file"
name="images[]"
id="galleryImages"
class="form-control"
accept="image/*"
multiple
required>

<small class="text-muted">

You may select multiple images.

</small>

</div>

</div>

<div class="mb-4">

<label class="form-label fw-semibold">

Image Preview

</label>

<div
id="previewContainer"
class="d-flex flex-wrap gap-3">

</div>

<div
id="imageCount"
class="text-muted mt-2">

No images selected.

</div>

</div>

<div class="d-flex gap-2">

<button
type="submit"
name="save"
class="btn btn-success rounded-pill px-4">

💾 Save Images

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
"No images selected.";

imageCount.className =
"text-muted mt-2";

return;

}

imageCount.textContent =
files.length +
(
files.length === 1
? " image selected."
: " images selected."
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
"150px";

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
```
