<?php

include "../../includes/session.php";
include "../../includes/db.php";

$spots = mysqli_query(
    $conn,
    "
    SELECT spot_id, spot_name
    FROM tourist_spots
    ORDER BY spot_name ASC
    "
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Activity</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="page-title">
🎯 Add New Activity
</h2>

<p class="page-subtitle">
Add an activity and optionally assign it to a tourist spot.
</p>

</div>

<a
href="index.php"
class="btn btn-secondary rounded-pill px-4">

← Back to Activities

</a>

</div>

<div class="card shadow border-0 rounded-4">

<div class="card-body p-4">

<form
action="save.php"
method="POST"
enctype="multipart/form-data"
id="activityForm">

<div class="row">

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Tourist Spot
</label>

<select
name="spot_id"
class="form-select">

<option value="">
None / Not connected to a tourist spot
</option>

<?php

if($spots && mysqli_num_rows($spots) > 0){

while($spot = mysqli_fetch_assoc($spots)){

?>

<option value="<?php echo htmlspecialchars($spot['spot_id']); ?>">

<?php echo htmlspecialchars($spot['spot_name']); ?>

</option>

<?php

}

}

?>

</select>

<small class="text-muted">
Optional. Select a tourist spot if this activity is associated with one.
</small>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Activity Name
</label>

<input
type="text"
name="activity_name"
class="form-control"
placeholder="Enter activity name"
required>

</div>

<div class="col-12 mb-4">

<label class="form-label fw-semibold">
Description
</label>

<textarea
name="description"
rows="5"
class="form-control"
placeholder="Write a description..."
required></textarea>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Duration
</label>

<input
type="number"
name="duration"
min="1"
step="1"
inputmode="numeric"
class="form-control"
placeholder="Example: 2">

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Price
</label>

<div class="input-group">

<select
id="priceType"
class="form-select"
style="max-width:180px;">

<option value="free">
Free Entrance
</option>

<option value="paid">
Paid
</option>

</select>

<input
type="text"
name="price"
id="price"
class="form-control"
placeholder="Free Entrance"
value="Free Entrance"
required>

</div>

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

<option value="Closed">
Closed
</option>

</select>

</div>

<div class="col-12 mb-4">

<label class="form-label fw-semibold">
Activity Images
</label>

<input
type="file"
name="images[]"
id="activityImages"
class="form-control"
accept="image/*"
multiple
required>

<small class="d-block text-muted mt-2">
Select at least 2 images. You can select as many images as needed.
</small>

<div
id="imageCount"
class="text-muted mt-2">
No images selected.
</div>

<div
class="row mt-3"
id="previewContainer">
</div>

</div>

<div class="col-12">

<button
type="submit"
name="save"
class="btn btn-success rounded-pill px-4">

💾 Save Activity

</button>

<a
href="index.php"
class="btn btn-outline-secondary rounded-pill px-4">

Cancel

</a>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

<script>

const priceType =
document.getElementById("priceType");

const price =
document.getElementById("price");

const activityImages =
document.getElementById("activityImages");

const imageCount =
document.getElementById("imageCount");

const previewContainer =
document.getElementById("previewContainer");

priceType.addEventListener("change", function(){

    if(this.value === "free"){

        price.value = "Free Entrance";
        price.placeholder = "Free Entrance";

    }else{

        price.value = "";
        price.placeholder = "Enter price amount";

    }

});

activityImages.addEventListener("change", function(){

    const files = this.files;

    imageCount.textContent =
        files.length +
        (files.length === 1 ? " image selected." : " images selected.");

    if(files.length < 2){

        imageCount.className =
            "text-danger mt-2";

    }else{

        imageCount.className =
            "text-success mt-2";

    }

    previewContainer.innerHTML = "";

    Array.from(files).forEach(function(file){

        const reader =
            new FileReader();

        reader.onload = function(e){

            const div =
                document.createElement("div");

            div.className =
                "col-md-3 mb-3";

            div.innerHTML = `

                <img
                    src="${e.target.result}"
                    class="img-fluid rounded shadow"
                    style="
                        height:180px;
                        width:100%;
                        object-fit:cover;
                    "
                >

            `;

            previewContainer.appendChild(div);

        };

        reader.readAsDataURL(file);

    });

});

document.getElementById("activityForm")
.addEventListener("submit", function(event){

    if(activityImages.files.length < 2){

        event.preventDefault();

        alert("Please select at least 2 images.");

    }

});

</script>

</body>

</html>