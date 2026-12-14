<?php

include "../../includes/session.php";
include "../../includes/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Accommodation</title>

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

.amenities-container{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:5px;
}

.amenity-tag{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 14px;
    background:#fff0f0;
    border:1px solid #f1caca;
    color:#d94a4f;
    border-radius:25px;
    font-size:14px;
    font-weight:600;
}

.amenity-remove{
    border:none;
    background:none;
    color:#d94a4f;
    font-size:17px;
    line-height:1;
    padding:0;
    cursor:pointer;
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
🏨 Add Accommodation
</h2>

<p class="text-muted mb-0">
Add a new tourism accommodation to the system.
</p>

</div>

<div class="card shadow border-0 rounded-4 accommodation-card">

<div class="card-header bg-primary text-white py-3 rounded-top-4">

<h4 class="mb-0">
Accommodation Information
</h4>

</div>

<div class="card-body p-4">

<form
action="save.php"
method="POST"
enctype="multipart/form-data"
onsubmit="return validateImages()">

<div class="row g-4">

<div class="col-md-6">

<label class="form-label fw-semibold">
Accommodation Name
</label>

<input
type="text"
name="accommodation_name"
class="form-control"
placeholder="Enter accommodation name"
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
value="<?php echo $spot['spot_id']; ?>">

<?php echo htmlspecialchars($spot['spot_name']); ?>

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

<option value="Hotel">
Hotel
</option>

<option value="Resort">
Resort
</option>

<option value="Inn">
Inn
</option>

<option value="Lodge">
Lodge
</option>

<option value="Guesthouse">
Guesthouse
</option>

<option value="Homestay">
Homestay
</option>

<option value="Transient">
Transient
</option>


<option value="Other">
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

<option value="Baybay Norte">Baybay Norte</option>
<option value="Baybay Sur">Baybay Sur</option>
<option value="Bolaoen">Bolaoen</option>
<option value="Cabalitian">Cabalitian</option>
<option value="Calumbuyan">Calumbuyan</option>
<option value="Camagsingalan">Camagsingalan</option>
<option value="Caoayan">Caoayan</option>
<option value="Capantolan">Capantolan</option>
<option value="Macaycayawan">Macaycayawan</option>
<option value="Paitan East">Paitan East</option>
<option value="Paitan West">Paitan West</option>
<option value="Pangascasan">Pangascasan</option>
<option value="Poblacion">Poblacion</option>
<option value="Santo Domingo">Santo Domingo</option>
<option value="Seselangen">Seselangen</option>
<option value="Sioasio East">Sioasio East</option>
<option value="Sioasio West">Sioasio West</option>
<option value="Victoria">Victoria</option>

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
placeholder="Enter accommodation description..."
required></textarea>

</div>

<div class="col-md-6">

<label class="form-label fw-semibold">
Specific Address
</label>

<input
type="text"
name="address"
class="form-control"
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

<option value="Open">
Open
</option>

<option value="Closed">
Closed
</option>

</select>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Amenities
</label>

<div class="d-flex gap-2">

<input
type="text"
id="amenityInput"
class="form-control"
placeholder="Enter an amenity">

<button
type="button"
class="btn btn-primary rounded-pill px-4"
onclick="addAmenity()">

Add

</button>

</div>

<div
id="amenityContainer"
class="amenities-container mt-3">

</div>

<input
type="hidden"
name="amenities"
id="amenities">

<small class="text-muted">
Type an amenity and click Add. You can add as many as needed.
</small>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Exact Location
</label>

<div id="map"></div>

<div class="map-info text-muted mt-2">

Click on the map to place the accommodation marker.
You can also drag the marker to adjust the exact location.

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
placeholder="Click the map"
readonly>

</div>

<input
type="hidden"
name="google_map"
id="google_map">

<div class="col-12">

<label class="form-label fw-semibold">
Accommodation Images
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
At least 2 images are required.
</small>

<div
id="imageError"
class="text-danger mt-2"
style="display:none;">

Please select at least 2 images.

</div>

</div>

<div class="col-12">

<label class="form-label fw-semibold">
Image Preview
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
name="save"
class="btn btn-success rounded-pill px-5">

💾 Save Accommodation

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

const sualCenter = [
16.0667,
120.1000
];

const map = L.map("map").setView(
    sualCenter,
    13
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

map.on(
    "click",
    function(e){

        const lat =
        e.latlng.lat;

        const lng =
        e.latlng.lng;

        if(marker){

            marker.setLatLng(
                [lat,lng]
            );

        }else{

            marker =
            L.marker(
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

        }

        updateLocation(
            lat,
            lng
        );

    }
);

let amenities = [];

function addAmenity(){

    const input =
    document.getElementById(
        "amenityInput"
    );

    const value =
    input.value.trim();

    if(value === ""){
        return;
    }

    if(amenities.includes(value)){

        input.value = "";

        input.focus();

        return;

    }

    amenities.push(value);

    renderAmenities();

    input.value = "";

    input.focus();

}

function removeAmenity(index){

    amenities.splice(
        index,
        1
    );

    renderAmenities();

}

function renderAmenities(){

    const container =
    document.getElementById(
        "amenityContainer"
    );

    const hidden =
    document.getElementById(
        "amenities"
    );

    container.innerHTML = "";

    amenities.forEach(
        function(amenity,index){

            const tag =
            document.createElement(
                "div"
            );

            tag.className =
            "amenity-tag";

            const text =
            document.createElement(
                "span"
            );

            text.textContent =
            amenity;

            const remove =
            document.createElement(
                "button"
            );

            remove.type =
            "button";

            remove.className =
            "amenity-remove";

            remove.textContent =
            "×";

            remove.onclick =
            function(){

                removeAmenity(index);

            };

            tag.appendChild(
                text
            );

            tag.appendChild(
                remove
            );

            container.appendChild(
                tag
            );

        }
    );

    hidden.value =
    JSON.stringify(amenities);

}

document.getElementById(
    "amenityInput"
).addEventListener(
    "keydown",
    function(event){

        if(event.key === "Enter"){

            event.preventDefault();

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

    const selectedFiles =
    event.target.files;

    if(selectedFiles.length < 2){

        error.style.display =
        "block";

    }else{

        error.style.display =
        "none";

    }

    for(
        let i = 0;
        i < selectedFiles.length;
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

            container.appendChild(
                img
            );

        };

        reader.readAsDataURL(
            selectedFiles[i]
        );

    }

}

function validateImages(){

    const input =
    document.getElementById(
        "accommodationImages"
    );

    if(input.files.length < 2){

        document.getElementById(
            "imageError"
        ).style.display =
        "block";

        input.focus();

        return false;

    }

    return true;

}

</script>

</body>

</html>