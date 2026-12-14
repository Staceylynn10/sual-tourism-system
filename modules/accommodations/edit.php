<?php

include "../../includes/session.php";
include "../../includes/db.php";

if(!isset($_GET['id'])){

    header("Location:index.php");
    exit();

}

$id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$query = "
SELECT *
FROM accommodations
WHERE accommodation_id='$id'
";

$result = mysqli_query(
    $conn,
    $query
);

if(!$result || mysqli_num_rows($result) == 0){

    header("Location:index.php");
    exit();

}

$row = mysqli_fetch_assoc($result);

$images = mysqli_query(
    $conn,
    "
    SELECT *
    FROM accommodations_images
    WHERE accommodation_id='".$row['accommodation_id']."'
    ORDER BY image_id ASC
    "
);

$existingImageCount = 0;

if($images){

    $existingImageCount = mysqli_num_rows($images);

}

$amenities = [];

if(!empty($row['amenities'])){

    $decodedAmenities = json_decode(
        $row['amenities'],
        true
    );

    if(is_array($decodedAmenities)){

        $amenities = array_filter(
            array_map(
                'trim',
                $decodedAmenities
            )
        );

    }else{

        $amenities = preg_split(
            "/\r\n|\r|\n/",
            $row['amenities']
        );

        $amenities = array_filter(
            array_map(
                'trim',
                $amenities
            )
        );

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Accommodation</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>

.form-label{
    margin-bottom:8px;
}

.form-control,
.form-select{
    min-height:44px;
}

textarea.form-control{
    min-height:130px;
}

.accommodation-card{
    width:100%;
}

.current-image{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:12px;
    border:1px solid #ddd;
}

#map{
    width:100%;
    height:400px;
    border-radius:16px;
    border:1px solid #ddd;
    overflow:hidden;
}

.map-info{
    font-size:14px;
}

.amenities-input-group{
    display:flex;
    gap:10px;
}

.amenities-input-group .form-control{
    flex:1;
}

.amenities-list{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:15px;
}

.amenity-item{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:9px 15px;
    border:1px solid #ddd;
    border-radius:25px;
    background:#fff;
    color:#555;
    font-size:14px;
}

.remove-amenity{
    border:none;
    background:none;
    color:#999;
    font-size:18px;
    line-height:1;
    padding:0;
    cursor:pointer;
}

.remove-amenity:hover{
    color:#dc3545;
}

</style>

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="page-header mb-4">

<h2 class="fw-bold text-primary">
🏨 Edit Accommodation
</h2>

<p class="text-muted mb-0">
Update the accommodation information.
</p>

</div>

<div class="card shadow border-0 rounded-4 accommodation-card">

<div class="card-header bg-warning py-3 rounded-top-4">

<h4 class="mb-0">
Accommodation Information
</h4>

</div>

<div class="card-body p-4">

<form
action="update.php"
method="POST"
enctype="multipart/form-data"
onsubmit="return validateImages()">

<input
type="hidden"
name="accommodation_id"
value="<?php echo $row['accommodation_id']; ?>">

<div class="row g-4">

<div class="col-md-6">

<label class="form-label fw-semibold">
Accommodation Name
</label>

<input
type="text"
name="accommodation_name"
class="form-control"
value="<?php echo htmlspecialchars($row['accommodation_name']); ?>"
required>

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Nearby Tourist Spot
</label>

<select
name="spot_id"
class="form-select">

<option value="">
None / Not connected to a tourist spot
</option>

<?php

$spots = mysqli_query(
    $conn,
    "
    SELECT spot_id, spot_name
    FROM tourist_spots
    ORDER BY spot_name ASC
    "
);

if($spots){

    while($spot = mysqli_fetch_assoc($spots)){

?>

<option
value="<?php echo $spot['spot_id']; ?>"
<?php

if(
    !empty($row['spot_id']) &&
    $spot['spot_id'] == $row['spot_id']
){

    echo "selected";

}

?>>

<?php

echo htmlspecialchars(
    $spot['spot_name']
);

?>

</option>

<?php

    }

}

?>

</select>

</div>

<div class="col-md-6">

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
value="Hotel"
<?php if($row['category']=="Hotel") echo "selected"; ?>>
Hotel
</option>

<option
value="Resort"
<?php if($row['category']=="Resort") echo "selected"; ?>>
Resort
</option>

<option
value="Inn"
<?php if($row['category']=="Inn") echo "selected"; ?>>
Inn
</option>

<option
value="Lodge"
<?php if($row['category']=="Lodge") echo "selected"; ?>>
Lodge
</option>

<option
value="Guesthouse"
<?php if($row['category']=="Guesthouse") echo "selected"; ?>>
Guesthouse
</option>

<option
value="Homestay"
<?php if($row['category']=="Homestay") echo "selected"; ?>>
Homestay
</option>

<option
value="Transient"
<?php if($row['category']=="Transient") echo "selected"; ?>>
Transient
</option>

<option
value="Other"
<?php if($row['category']=="Other") echo "selected"; ?>>
Other
</option>

</select>

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Barangay
</label>

<select
name="barangay"
class="form-select"
required>

<option value="">
Select Barangay
</option>

<option value="Baybay Norte" <?php if($row['barangay']=="Baybay Norte") echo "selected"; ?>>Baybay Norte</option>
<option value="Baybay Sur" <?php if($row['barangay']=="Baybay Sur") echo "selected"; ?>>Baybay Sur</option>
<option value="Bolaoen" <?php if($row['barangay']=="Bolaoen") echo "selected"; ?>>Bolaoen</option>
<option value="Cabalitian" <?php if($row['barangay']=="Cabalitian") echo "selected"; ?>>Cabalitian</option>
<option value="Calumbuyan" <?php if($row['barangay']=="Calumbuyan") echo "selected"; ?>>Calumbuyan</option>
<option value="Camagsingalan" <?php if($row['barangay']=="Camagsingalan") echo "selected"; ?>>Camagsingalan</option>
<option value="Caoayan" <?php if($row['barangay']=="Caoayan") echo "selected"; ?>>Caoayan</option>
<option value="Capantolan" <?php if($row['barangay']=="Capantolan") echo "selected"; ?>>Capantolan</option>
<option value="Macaycayawan" <?php if($row['barangay']=="Macaycayawan") echo "selected"; ?>>Macaycayawan</option>
<option value="Paitan East" <?php if($row['barangay']=="Paitan East") echo "selected"; ?>>Paitan East</option>
<option value="Paitan West" <?php if($row['barangay']=="Paitan West") echo "selected"; ?>>Paitan West</option>
<option value="Pangascasan" <?php if($row['barangay']=="Pangascasan") echo "selected"; ?>>Pangascasan</option>
<option value="Poblacion" <?php if($row['barangay']=="Poblacion") echo "selected"; ?>>Poblacion</option>
<option value="Santo Domingo" <?php if($row['barangay']=="Santo Domingo") echo "selected"; ?>>Santo Domingo</option>
<option value="Seselangen" <?php if($row['barangay']=="Seselangen") echo "selected"; ?>>Seselangen</option>
<option value="Sioasio East" <?php if($row['barangay']=="Sioasio East") echo "selected"; ?>>Sioasio East</option>
<option value="Sioasio West" <?php if($row['barangay']=="Sioasio West") echo "selected"; ?>>Sioasio West</option>
<option value="Victoria" <?php if($row['barangay']=="Victoria") echo "selected"; ?>>Victoria</option>

</select>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Description
</label>

<textarea
name="description"
class="form-control"
rows="5"
required><?php echo htmlspecialchars($row['description']); ?></textarea>

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Specific Address
</label>

<input
type="text"
name="address"
class="form-control"
value="<?php echo htmlspecialchars($row['address']); ?>"
placeholder="Street, landmark, building, etc.">

</div>

<div class="col-md-6">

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

<div class="col-md-6">

<label class="form-label fw-semibold">
Contact Person
</label>

<input
type="text"
name="contact_person"
class="form-control"
value="<?php echo htmlspecialchars($row['contact_person'] ?? ''); ?>"
placeholder="Enter contact person's name">

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>"
placeholder="example@email.com">

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Operating Hours
</label>

<input
type="text"
name="operating_hours"
class="form-control"
value="<?php echo htmlspecialchars($row['operating_hours']); ?>"
placeholder="8:00 AM - 5:00 PM">

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Status
</label>

<select
name="status"
class="form-select"
required>

<option
value="Open"
<?php if($row['status']=="Open") echo "selected"; ?>>
Open
</option>

<option
value="Closed"
<?php if($row['status']=="Closed") echo "selected"; ?>>
Closed
</option>

</select>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Amenities
</label>

<div class="amenities-input-group">

<input
type="text"
id="amenityInput"
class="form-control"
placeholder="Type an amenity, e.g. Free WiFi">

<button
type="button"
class="btn btn-primary px-4"
onclick="addAmenity()">

Add

</button>

</div>

<div
id="amenitiesList"
class="amenities-list">

<?php

foreach($amenities as $amenity){

?>

<div
class="amenity-item">

<span>
<?php echo htmlspecialchars($amenity); ?>
</span>

<button
type="button"
class="remove-amenity"
onclick="removeAmenity(this)">

&times;

</button>

</div>

<?php

}

?>

</div>

<input
type="hidden"
name="amenities"
id="amenitiesInput"
value="<?php echo htmlspecialchars(implode("\n", $amenities)); ?>">

<small class="text-muted d-block mt-2">

Type the available amenities and click Add. You can add as many as needed.

</small>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Exact Location
</label>

<div id="map"></div>

<div class="map-info text-muted mt-2">

Click on the map to change the location. You can also drag the marker to adjust the exact location.

</div>

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Latitude
</label>

<input
type="text"
name="latitude"
id="latitude"
class="form-control"
value="<?php echo htmlspecialchars($row['latitude'] ?? ''); ?>"
placeholder="Click the map"
readonly>

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Longitude
</label>

<input
type="text"
name="longitude"
id="longitude"
class="form-control"
value="<?php echo htmlspecialchars($row['longitude'] ?? ''); ?>"
placeholder="Click the map"
readonly>

</div>

<input
type="hidden"
name="google_map"
id="google_map"
value="<?php echo htmlspecialchars($row['google_map'] ?? ''); ?>">

<div class="col-12">

<label class="form-label fw-semibold">
Current Images
</label>

<div class="row g-3">

<?php

if($existingImageCount > 0){

    mysqli_data_seek($images,0);

    while($img = mysqli_fetch_assoc($images)){

?>

<div class="col-md-3">

<div class="text-center">

<img
src="../../uploads/<?php echo htmlspecialchars($img['image']); ?>"
class="current-image"
alt="Accommodation Image">

<a
href="./delete_image.php?id=<?php echo $img['image_id']; ?>&accommodation=<?php echo $row['accommodation_id']; ?>"
class="btn btn-danger btn-sm mt-2 rounded-pill px-3"
onclick="return confirm('Delete this image?');">

🗑 Delete

</a>

</div>

</div>

<?php

    }

}else{

?>

<div class="col-12">

<div class="alert alert-secondary mb-0">

No images uploaded yet.

</div>

</div>

<?php

}

?>

</div>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Add More Images
</label>

<input
type="file"
name="images[]"
id="accommodationImages"
class="form-control"
accept="image/*"
multiple
onchange="previewImages(event)">

<small class="text-muted">

<?php

if($existingImageCount == 0){

    echo "Please select at least 2 images.";

}elseif($existingImageCount == 1){

    echo "Please select at least 1 image.";

}else{

    echo "You may add new images or leave this blank.";

}

?>

</small>

<div
id="imageError"
class="text-danger mt-2"
style="display:none;">

</div>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
New Image Preview
</label>

<div
id="previewContainer"
class="d-flex flex-wrap gap-3">

</div>

</div>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

<a
href="index.php"
class="btn btn-secondary rounded-pill px-4">

Cancel

</a>

<button
type="submit"
name="update"
class="btn btn-success rounded-pill px-5">

💾 Update Accommodation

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

const existingLatitude =
<?php
echo !empty($row['latitude'])
    ? (float)$row['latitude']
    : 'null';
?>;

const existingLongitude =
<?php
echo !empty($row['longitude'])
    ? (float)$row['longitude']
    : 'null';
?>;

const sualCenter = [
    16.0667,
    120.1000
];

let initialLocation = sualCenter;

let initialZoom = 13;

if(
    existingLatitude !== null &&
    existingLongitude !== null
){

    initialLocation = [
        existingLatitude,
        existingLongitude
    ];

    initialZoom = 17;

}

const map = L.map("map").setView(
    initialLocation,
    initialZoom
);

L.tileLayer(
    "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
        maxZoom:19,
        attribution:"&copy; OpenStreetMap contributors"
    }
).addTo(map);

let marker = null;

function updateLocation(lat,lng){

    document.getElementById(
        "latitude"
    ).value = lat.toFixed(8);

    document.getElementById(
        "longitude"
    ).value = lng.toFixed(8);

    document.getElementById(
        "google_map"
    ).value =
        "https://www.google.com/maps?q=" +
        lat.toFixed(8) +
        "," +
        lng.toFixed(8);

}

function createMarker(lat,lng){

    marker = L.marker(
        [lat,lng],
        {
            draggable:true
        }
    ).addTo(map);

    marker.on(
        "dragend",
        function(){

            const position =
                marker.getLatLng();

            updateLocation(
                position.lat,
                position.lng
            );

        }
    );

    updateLocation(
        lat,
        lng
    );

}

if(
    existingLatitude !== null &&
    existingLongitude !== null
){

    createMarker(
        existingLatitude,
        existingLongitude
    );

}

map.on(
    "click",
    function(e){

        const lat = e.latlng.lat;

        const lng = e.latlng.lng;

        if(marker){

            marker.setLatLng(
                [lat,lng]
            );

        }else{

            createMarker(
                lat,
                lng
            );

        }

        updateLocation(
            lat,
            lng
        );

    }
);

function addAmenity(){

    const input =
        document.getElementById(
            "amenityInput"
        );

    const value =
        input.value.trim();

    if(value === ""){

        input.focus();

        return;

    }

    const currentAmenities =
        document.getElementById(
            "amenitiesInput"
        ).value
        .split("\n")
        .map(item => item.trim())
        .filter(item => item !== "");

    if(
        currentAmenities.some(
            item =>
            item.toLowerCase() ===
            value.toLowerCase()
        )
    ){

        input.value = "";

        return;

    }

    currentAmenities.push(value);

    document.getElementById(
        "amenitiesInput"
    ).value =
        currentAmenities.join("\n");

    const item =
        document.createElement("div");

    item.className =
        "amenity-item";

    const text =
        document.createElement("span");

    text.textContent =
        value;

    const button =
        document.createElement("button");

    button.type =
        "button";

    button.className =
        "remove-amenity";

    button.innerHTML =
        "&times;";

    button.onclick =
        function(){

            removeAmenity(button);

        };

    item.appendChild(text);

    item.appendChild(button);

    document.getElementById(
        "amenitiesList"
    ).appendChild(item);

    input.value = "";

    input.focus();

}

function removeAmenity(button){

    const item =
        button.parentElement;

    const value =
        item.querySelector(
            "span"
        ).textContent.trim();

    const input =
        document.getElementById(
            "amenitiesInput"
        );

    const currentAmenities =
        input.value
        .split("\n")
        .map(item => item.trim())
        .filter(item => item !== "");

    const updatedAmenities =
        currentAmenities.filter(
            amenity =>
            amenity.toLowerCase() !==
            value.toLowerCase()
        );

    input.value =
        updatedAmenities.join("\n");

    item.remove();

}

document.getElementById(
    "amenityInput"
).addEventListener(
    "keydown",
    function(e){

        if(e.key === "Enter"){

            e.preventDefault();

            addAmenity();

        }

    }
);

function previewImages(event){

    const container =
        document.getElementById(
            "previewContainer"
        );

    const error =
        document.getElementById(
            "imageError"
        );

    container.innerHTML = "";

    const files =
        event.target.files;

    const totalImages =
        <?php echo $existingImageCount; ?> +
        files.length;

    if(totalImages < 2){

        if(
            <?php echo $existingImageCount; ?> == 0
        ){

            error.textContent =
                "Please select at least 2 images.";

        }else{

            error.textContent =
                "Please select at least 1 image.";

        }

        error.style.display =
            "block";

    }else{

        error.textContent = "";

        error.style.display =
            "none";

    }

    for(
        let i = 0;
        i < files.length;
        i++
    ){

        const reader =
            new FileReader();

        reader.onload =
            function(e){

                const img =
                    document.createElement(
                        "img"
                    );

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

                img.style.boxShadow =
                    "0 5px 15px rgba(0,0,0,.08)";

                container.appendChild(img);

            };

        reader.readAsDataURL(
            files[i]
        );

    }

}

function validateImages(){

    const input =
        document.getElementById(
            "accommodationImages"
        );

    const error =
        document.getElementById(
            "imageError"
        );

    const totalImages =
        <?php echo $existingImageCount; ?> +
        input.files.length;

    if(totalImages < 2){

        if(
            <?php echo $existingImageCount; ?> == 0
        ){

            error.textContent =
                "This accommodation needs at least 2 images. Please select at least 2 images.";

        }else{

            error.textContent =
                "This accommodation needs at least 2 images. Please add at least 1 more image.";

        }

        error.style.display =
            "block";

        input.focus();

        return false;

    }

    return true;

}

</script>

</body>

</html>