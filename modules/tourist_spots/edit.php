<?php

include "../../includes/session.php";
include "../../includes/db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = "
SELECT *
FROM tourist_spots
WHERE spot_id='$id'
";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

$barangays = [
    "Baquioen",
    "Baybay Norte",
    "Baybay Sur",
    "Bolaoen",
    "Cabalitian",
    "Calumbuyan",
    "Camagsingalan",
    "Caoayan",
    "Capantolan",
    "Macaycayawan",
    "Paitan East",
    "Paitan West",
    "Pangascasan",
    "Poblacion",
    "Santo Domingo",
    "Seselangen",
    "Sioasio East",
    "Sioasio West",
    "Victoria"
];

$entranceFee = trim($row['entrance_fee']);

$isFreeEntrance = (
    strtolower($entranceFee) === "free entrance" ||
    strtolower($entranceFee) === "free"
);

$galleryCountQuery = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tourist_images
    WHERE spot_id='".$row['spot_id']."'
    "
);

$galleryCount = 0;

if ($galleryCountQuery) {

    $galleryCountRow =
        mysqli_fetch_assoc($galleryCountQuery);

    $galleryCount =
        (int)$galleryCountRow['total'];

}

$totalExistingImages =
    $galleryCount + (!empty($row['image']) ? 1 : 0);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Tourist Spot</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>

#map {
    height: 400px;
    border-radius: 15px;
    border: 2px solid #ddd;
}

</style>

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="page-header mb-4">

<h2 class="fw-bold text-warning">
✏ Edit Tourist Spot
</h2>

<p class="text-muted">
Update the information of this tourist destination.
</p>

</div>

<div class="card shadow border-0 rounded-4">

<div class="card-body p-4">

<form
action="update.php"
method="POST"
enctype="multipart/form-data"
id="touristSpotForm">

<input
type="hidden"
name="spot_id"
value="<?php echo htmlspecialchars($row['spot_id']); ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Tourist Spot Name
</label>

<input
type="text"
name="spot_name"
class="form-control"
value="<?php echo htmlspecialchars($row['spot_name']); ?>"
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

<option value="">
Select Category
</option>

<option
value="Beach"
<?php if ($row['category'] == "Beach") echo "selected"; ?>>

Beach

</option>

<option
value="Nature"
<?php if ($row['category'] == "Nature") echo "selected"; ?>>

Nature

</option>

<option
value="Historical"
<?php if ($row['category'] == "Historical") echo "selected"; ?>>

Historical

</option>

<option
value="Religious"
<?php if ($row['category'] == "Religious") echo "selected"; ?>>

Religious

</option>

<option
value="Resort"
<?php if ($row['category'] == "Resort") echo "selected"; ?>>

Resort

</option>

<option
value="Adventure"
<?php if ($row['category'] == "Adventure") echo "selected"; ?>>

Adventure

</option>

<option
value="Cultural"
<?php if ($row['category'] == "Cultural") echo "selected"; ?>>

Cultural

</option>

<option
value="Other"
<?php if ($row['category'] == "Other") echo "selected"; ?>>

Other

</option>

</select>

</div>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Description
</label>

<textarea
name="description"
class="form-control"
rows="5"
required><?php echo htmlspecialchars($row['description']); ?></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Barangay
</label>

<select
name="location"
class="form-select"
required>

<option value="">
Select Barangay
</option>

<?php foreach ($barangays as $barangay) { ?>

<option
value="<?php echo htmlspecialchars($barangay); ?>"
<?php if ($row['location'] == $barangay) echo "selected"; ?>>

<?php echo htmlspecialchars($barangay); ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Contact Number
</label>

<input
type="tel"
name="contact"
pattern="09[0-9]{9}"
maxlength="11"
minlength="11"
inputmode="numeric"
class="form-control"
value="<?php echo htmlspecialchars($row['contact']); ?>"
placeholder="09XXXXXXXXX">

</div>

</div>

<div class="row">

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Latitude
</label>

<input
type="text"
id="latitude"
name="latitude"
class="form-control"
value="<?php echo htmlspecialchars($row['latitude']); ?>"
readonly>

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Longitude
</label>

<input
type="text"
id="longitude"
name="longitude"
class="form-control"
value="<?php echo htmlspecialchars($row['longitude']); ?>"
readonly>

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Google Maps Link
</label>

<input
type="text"
id="google_map"
name="google_map"
class="form-control"
value="<?php echo htmlspecialchars($row['google_map']); ?>"
readonly>

</div>

</div>

<div class="mb-4">

<label class="form-label fw-semibold">
Pin Location on Map
</label>

<div id="map"></div>

<small class="text-muted">
Click anywhere on the map or drag the marker to change the tourist spot location.
</small>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Opening Hours
</label>

<input
type="text"
name="opening_hours"
class="form-control"
value="<?php echo htmlspecialchars($row['opening_hours']); ?>"
placeholder="8:00 AM - 5:00 PM">

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Entrance Fee
</label>

<select
name="entrance_type"
id="entrance_type"
class="form-select"
onchange="toggleEntranceFee()"
required>

<option value="">
Select Entrance Fee Type
</option>

<option
value="Free Entrance"
<?php if ($isFreeEntrance) echo "selected"; ?>>

Free Entrance

</option>

<option
value="Paid"
<?php if (!$isFreeEntrance && !empty($entranceFee)) echo "selected"; ?>>

Paid

</option>

</select>

</div>

</div>

<div
class="mb-3"
id="paidFeeContainer"
style="<?php echo (!$isFreeEntrance && !empty($entranceFee)) ? '' : 'display:none;'; ?>">

<label class="form-label fw-semibold">
Entrance Fee Amount
</label>

<input
type="text"
name="entrance_fee"
id="entrance_fee"
class="form-control"
value="<?php echo !$isFreeEntrance ? htmlspecialchars($entranceFee) : ''; ?>"
placeholder="Example: ₱100">

<small class="text-muted">
Enter the entrance fee amount.
</small>

</div>

<div class="row">

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Status
</label>

<select
name="status"
class="form-select">

<option
value="Open"
<?php if ($row['status'] == "Open") echo "selected"; ?>>

Open

</option>

<option
value="Closed"
<?php if ($row['status'] == "Closed") echo "selected"; ?>>

Closed

</option>

</select>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Change Main Image
</label>

<input
type="file"
name="image"
class="form-control"
accept="image/*"
onchange="previewImage(event)">

</div>

</div>

<div class="text-center mb-4">

<?php if (!empty($row['image'])) { ?>

<img
id="preview"
src="../../uploads/<?php echo htmlspecialchars($row['image']); ?>"
style="
max-width:350px;
height:220px;
object-fit:cover;
border-radius:15px;
border:3px solid #ddd;
box-shadow:0 10px 25px rgba(0,0,0,.15);
">

<?php } else { ?>

<img
id="preview"
src="https://placehold.co/400x250?text=No+Image"
style="
max-width:350px;
height:220px;
object-fit:cover;
border-radius:15px;
border:3px dashed #ccc;
">

<?php } ?>

</div>

<hr class="my-4">

<h4 class="fw-bold mb-3">
🖼 Tourist Spot Gallery
</h4>

<div class="row mb-4">

<?php

$gallery = mysqli_query(
    $conn,
    "
    SELECT *
    FROM tourist_images
    WHERE spot_id='".$row['spot_id']."'
    ORDER BY image_id ASC
    "
);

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
href="delete_image.php?id=<?php echo $img['image_id']; ?>&spot=<?php echo $row['spot_id']; ?>"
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
Add Gallery Images
</label>

<input
type="file"
name="gallery_images[]"
id="galleryImages"
class="form-control"
accept="image/*"
multiple>

<small class="d-block text-muted mt-2">
Select as many gallery images as needed. You need at least 2 total images for this tourist spot.
</small>

<div
id="galleryImageCount"
class="text-muted mt-2">

No new images selected.

</div>

</div>

<div
id="galleryPreview"
class="d-flex flex-wrap gap-3 mb-4">
</div>

<div class="d-flex justify-content-end gap-2">

<a
href="index.php"
class="btn btn-secondary rounded-pill px-4">

Cancel

</a>

<button
type="submit"
name="update"
class="btn btn-warning rounded-pill px-5">

💾 Update Tourist Spot

</button>

</div>

</form>

</div>

</div>

</div>

</div>

<script
src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<script>

const existingImageCount =
    <?php echo $totalExistingImages; ?>;

function toggleEntranceFee() {

    const type =
        document.getElementById("entrance_type").value;

    const container =
        document.getElementById("paidFeeContainer");

    const fee =
        document.getElementById("entrance_fee");

    if (type === "Paid") {

        container.style.display = "block";

        fee.required = true;

    } else {

        container.style.display = "none";

        fee.required = false;

        fee.value = "";

    }

}

function previewImage(event) {

    const file =
        event.target.files[0];

    if (!file) {
        return;
    }

    const reader =
        new FileReader();

    reader.onload = function() {

        document.getElementById("preview").src =
            reader.result;

    };

    reader.readAsDataURL(file);

}

const galleryImages =
    document.getElementById("galleryImages");

const galleryPreview =
    document.getElementById("galleryPreview");

const galleryImageCount =
    document.getElementById("galleryImageCount");

galleryImages.addEventListener(
    "change",
    function() {

        const files =
            this.files;

        galleryPreview.innerHTML = "";

        if(files.length === 0){

            galleryImageCount.textContent =
                "No new images selected.";

            galleryImageCount.className =
                "text-muted mt-2";

            return;

        }

        galleryImageCount.textContent =
            files.length +
            (
                files.length === 1
                ? " new image selected."
                : " new images selected."
            );

        if(
            existingImageCount + files.length < 2
        ){

            galleryImageCount.className =
                "text-danger mt-2";

        }else{

            galleryImageCount.className =
                "text-success mt-2";

        }

        Array.from(files).forEach(
            function(file) {

                const reader =
                    new FileReader();

                reader.onload =
                    function(e) {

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

                        galleryPreview.appendChild(
                            wrapper
                        );

                    };

                reader.readAsDataURL(file);

            }
        );

    }
);

const latitude =
    document.getElementById("latitude");

const longitude =
    document.getElementById("longitude");

const googleMap =
    document.getElementById("google_map");

let currentLat =
    parseFloat(latitude.value);

let currentLng =
    parseFloat(longitude.value);

if (
    isNaN(currentLat) ||
    isNaN(currentLng)
) {

    currentLat = 16.0667;
    currentLng = 120.1000;

}

const map =
    L.map("map").setView(
        [currentLat, currentLng],
        15
    );

L.tileLayer(
    "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
        maxZoom: 19,
        attribution: "© OpenStreetMap"
    }
).addTo(map);

let marker =
    L.marker(
        [currentLat, currentLng],
        {
            draggable: true
        }
    ).addTo(map);

marker.bindPopup(
    "📍 Tourist Spot Location"
).openPopup();

function updateFields(position) {

    const lat =
        position.lat;

    const lng =
        position.lng;

    latitude.value =
        lat.toFixed(8);

    longitude.value =
        lng.toFixed(8);

    googleMap.value =
        "https://www.google.com/maps?q="
        +
        lat.toFixed(8)
        +
        ","
        +
        lng.toFixed(8);

}

updateFields({
    lat: currentLat,
    lng: currentLng
});

marker.on(
    "dragend",
    function() {

        const position =
            marker.getLatLng();

        updateFields(position);

        marker.bindPopup(
            "📍 Tourist Spot Location"
        ).openPopup();

    }
);

map.on(
    "click",
    function(e) {

        marker.setLatLng(e.latlng);

        updateFields(e.latlng);

        marker.bindPopup(
            "📍 Tourist Spot Location"
        ).openPopup();

    }
);

document
.getElementById("touristSpotForm")
.addEventListener(
    "submit",
    function(e) {

        if(
            latitude.value === "" ||
            longitude.value === ""
        ){

            e.preventDefault();

            alert(
                "Please set the tourist spot location on the map."
            );

            return false;

        }

        const newImages =
            galleryImages.files.length;

        const totalImages =
            existingImageCount + newImages;

        if(totalImages < 2){

            e.preventDefault();

            alert(
                "A tourist spot must have at least 2 images."
            );

            return false;

        }

    }
);

window.addEventListener(
    "resize",
    function() {

        map.invalidateSize();

    }
);

document.addEventListener(
    "DOMContentLoaded",
    function() {

        setTimeout(
            function() {

                map.invalidateSize();

            },
            500
        );

    }
);

setTimeout(
    function() {

        map.invalidateSize();

    },
    1000
);

toggleEntranceFee();

</script>

</body>

</html>