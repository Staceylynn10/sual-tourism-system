<?php

include "../../includes/session.php";
include "../../includes/db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$query = mysqli_query(
    $conn,
    "
    SELECT *
    FROM activities
    WHERE activity_id='$id'
    "
);

if (!$query || mysqli_num_rows($query) == 0) {
    header("Location: index.php");
    exit();
}

$row = mysqli_fetch_assoc($query);

$spots = mysqli_query(
    $conn,
    "
    SELECT spot_id, spot_name
    FROM tourist_spots
    ORDER BY spot_name ASC
    "
);

$gallery = mysqli_query(
    $conn,
    "
    SELECT *
    FROM activity_images
    WHERE activity_id='$id'
    ORDER BY image_id ASC
    "
);

$existingImageCount = 0;

if ($gallery) {
    $existingImageCount = mysqli_num_rows($gallery);
}

$currentPrice = isset($row['price'])
    ? trim($row['price'])
    : "Free Entrance";

if (
    $currentPrice == "" ||
    strtolower($currentPrice) == "free entrance"
) {

    $priceTypeValue = "free";
    $priceValue = "Free Entrance";

} else {

    $priceTypeValue = "paid";
    $priceValue = $currentPrice;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Activity</title>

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
✏ Edit Activity
</h2>

<p class="page-subtitle">
Update the activity information.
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
action="update.php"
method="POST"
enctype="multipart/form-data"
id="activityForm">

<input
type="hidden"
name="activity_id"
value="<?php echo htmlspecialchars($row['activity_id']); ?>">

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

if ($spots && mysqli_num_rows($spots) > 0) {

while ($spot = mysqli_fetch_assoc($spots)) {

?>

<option
value="<?php echo htmlspecialchars($spot['spot_id']); ?>"
<?php

if (
    isset($row['spot_id']) &&
    $row['spot_id'] !== null &&
    $row['spot_id'] == $spot['spot_id']
) {

    echo "selected";

}

?>>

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
value="<?php echo htmlspecialchars($row['activity_name']); ?>"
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
required><?php echo htmlspecialchars($row['description']); ?></textarea>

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
value="<?php echo htmlspecialchars($row['duration']); ?>"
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

<option
value="free"
<?php

if ($priceTypeValue == "free") {
    echo "selected";
}

?>>

Free Entrance

</option>

<option
value="paid"
<?php

if ($priceTypeValue == "paid") {
    echo "selected";
}

?>>

Paid

</option>

</select>

<input
type="text"
name="price"
id="price"
class="form-control"
value="<?php echo htmlspecialchars($priceValue); ?>"
placeholder="<?php echo $priceTypeValue == 'free' ? 'Free Entrance' : 'Enter price amount'; ?>"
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

<option
value="Open"
<?php

if ($row['status'] == "Open") {
    echo "selected";
}

?>>

Open

</option>

<option
value="Closed"
<?php

if ($row['status'] == "Closed") {
    echo "selected";
}

?>>

Closed

</option>

</select>

</div>

<div class="col-12 mb-4">

<label class="form-label fw-semibold">
Current Images
</label>

<div class="row">

<?php

if ($gallery && mysqli_num_rows($gallery) > 0) {

while ($img = mysqli_fetch_assoc($gallery)) {

?>

<div class="col-md-3 mb-3 text-center">

<img
src="../../uploads/<?php echo htmlspecialchars($img['image']); ?>"
class="img-fluid rounded shadow"
style="
height:180px;
width:100%;
object-fit:cover;
">

<a
href="delete_image.php?id=<?php echo $img['image_id']; ?>&activity=<?php echo $row['activity_id']; ?>"
class="btn btn-danger btn-sm mt-2"
onclick="return confirm('Delete this image?');">

🗑 Delete

</a>

</div>

<?php

}

} else {

?>

<div class="col-12">

<div class="alert alert-secondary mb-0">

No images uploaded.

</div>

</div>

<?php

}

?>

</div>

</div>

<div class="col-12 mb-4">

<label class="form-label fw-semibold">
Add More Images
</label>

<input
type="file"
name="images[]"
id="activityImages"
class="form-control"
accept="image/*"
multiple>

<small class="d-block text-muted mt-2">

Select as many images as you want.
New images will be added to the existing images and will not replace them.

</small>

<div
id="imageCount"
class="text-muted mt-2">

No new images selected.

</div>

<div
class="row mt-3"
id="previewContainer">
</div>

</div>

<div class="col-12">

<button
type="submit"
name="update"
class="btn btn-success rounded-pill px-4">

💾 Update Activity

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

const existingImageCount =
<?php echo $existingImageCount; ?>;

priceType.addEventListener(
"change",
function(){

    if(this.value === "free"){

        price.value = "Free Entrance";

        price.placeholder = "Free Entrance";

    }else{

        price.value = "";

        price.placeholder = "Enter price amount";

    }

}
);

activityImages.addEventListener(
"change",
function(){

    const files =
        this.files;

    previewContainer.innerHTML = "";

    if(files.length === 0){

        imageCount.textContent =
            "No new images selected.";

        imageCount.className =
            "text-muted mt-2";

        return;

    }

    const totalImages =
        existingImageCount + files.length;

    imageCount.textContent =
        files.length +
        (
            files.length === 1
            ? " new image selected."
            : " new images selected."
        )
        +
        " Total after adding: "
        +
        totalImages
        +
        ".";

    if(totalImages < 2){

        imageCount.className =
            "text-danger mt-2";

    }else{

        imageCount.className =
            "text-success mt-2";

    }

    Array.from(files).forEach(
        function(file){

            const reader =
                new FileReader();

            reader.onload =
                function(e){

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

                    previewContainer.appendChild(
                        div
                    );

                };

            reader.readAsDataURL(file);

        }
    );

}
);

document
.getElementById("activityForm")
.addEventListener(
"submit",
function(event){

    const newImages =
        activityImages.files.length;

    const totalImages =
        existingImageCount + newImages;

    if(totalImages < 2){

        event.preventDefault();

        if(existingImageCount === 0){

            alert(
                "This activity has no images. Please select at least 2 images."
            );

        }else{

            alert(
                "This activity needs at least 2 images. Please add at least " +
                (2 - existingImageCount) +
                " more image."
            );

        }

        return false;

    }

}
);

</script>

</body>

</html>