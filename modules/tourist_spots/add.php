<?php

include "../../includes/session.php";
include "../../includes/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Add Tourist Spot</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>

#map{

height:400px;
border-radius:15px;
border:2px solid #ddd;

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

➕ Add Tourist Spot

</h2>

<p class="text-muted">

Fill in the information below to add a new tourist destination.

</p>

</div>

<div class="card shadow border-0 rounded-4">

<div class="card-body p-4">

<form
action="save.php"
method="POST"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">

Tourist Spot Name

</label>

<input
type="text"
name="spot_name"
class="form-control"
placeholder="Enter tourist spot name"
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

<option value="Beach">
Beach
</option>

<option value="Nature">
Nature
</option>

<option value="Historical">
Historical
</option>

<option value="Religious">
Religious
</option>

<option value="Resort">
Resort
</option>

<option value="Adventure">
Adventure
</option>

<option value="Cultural">
Cultural
</option>

<option value="Other">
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
placeholder="Enter a short description..."
required></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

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

<option value="Baquioen">
Baquioen
</option>

<option value="Baybay Norte">
Baybay Norte
</option>

<option value="Baybay Sur">
Baybay Sur
</option>

<option value="Bolaoen">
Bolaoen
</option>

<option value="Cabalitian">
Cabalitian
</option>

<option value="Calumbuyan">
Calumbuyan
</option>

<option value="Camagsingalan">
Camagsingalan
</option>

<option value="Caoayan">
Caoayan
</option>

<option value="Capantolan">
Capantolan
</option>

<option value="Macaycayawan">
Macaycayawan
</option>

<option value="Paitan East">
Paitan East
</option>

<option value="Paitan West">
Paitan West
</option>

<option value="Pangascasan">
Pangascasan
</option>

<option value="Poblacion">
Poblacion
</option>

<option value="Santo Domingo">
Santo Domingo
</option>

<option value="Seselangen">
Seselangen
</option>

<option value="Sioasio East">
Sioasio East
</option>

<option value="Sioasio West">
Sioasio West
</option>

<option value="Victoria">
Victoria
</option>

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
readonly>

</div>

</div>

<div class="mb-4">

<label class="form-label fw-semibold">

Pin Location on Map

</label>

<div id="map"></div>

<small class="text-muted">

Click anywhere on the map or drag the marker to set the tourist spot location.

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
placeholder="8:00 AM - 5:00 PM">

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">

Entrance Fee

</label>

<select
name="entrance_fee_type"
id="entrance_fee_type"
class="form-select"
required>

<option value="">
Select Entrance Fee
</option>

<option value="Free Entrance">
Free Entrance
</option>

<option value="Paid Entrance">
Paid Entrance
</option>

</select>

</div>

</div>

<div
class="row"
id="paidEntranceContainer"
style="display:none;">

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">

Entrance Fee Amount

</label>

<input
type="text"
name="entrance_fee"
id="entrance_fee"
class="form-control"
placeholder="₱100">

</div>

</div>

<div class="row">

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

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">

Tourist Spot Images

</label>

<input
type="file"
name="images[]"
class="form-control"
accept="image/*"
multiple
onchange="previewImages(event)">

<small class="text-muted">

You may select 2–3 or more images.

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

</div>

<div class="d-flex justify-content-end gap-2">

<a
href="index.php"
class="btn btn-secondary rounded-pill px-4">

Cancel

</a>

<button
type="submit"
name="save"
class="btn btn-success rounded-pill px-5">

💾 Save Tourist Spot

</button>

</div>

</form>

</div>

</div>

</div>

</div>

<script>

function previewImages(event){

const container =
document.getElementById("previewContainer");

container.innerHTML="";

const files=event.target.files;

for(let i=0;i<files.length;i++){

const reader=new FileReader();

reader.onload=function(e){

const img=document.createElement("img");

img.src=e.target.result;

img.style.width="220px";
img.style.height="150px";
img.style.objectFit="cover";
img.style.borderRadius="12px";
img.style.border="2px solid #ddd";

container.appendChild(img);

}

reader.readAsDataURL(files[i]);

}

}

</script>

<script>

const entranceFeeType =
document.getElementById("entrance_fee_type");

const paidEntranceContainer =
document.getElementById("paidEntranceContainer");

const entranceFee =
document.getElementById("entrance_fee");

entranceFeeType.addEventListener(
"change",
function(){

if(this.value === "Paid Entrance"){

paidEntranceContainer.style.display = "block";

entranceFee.required = true;

}else{

paidEntranceContainer.style.display = "none";

entranceFee.required = false;

entranceFee.value = "";

}

}
);

</script>

<script
src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<script>

const latitude =
document.getElementById("latitude");

const longitude =
document.getElementById("longitude");

const googleMap =
document.getElementById("google_map");

const map =
L.map("map").setView(
[16.0667,120.1000],
13
);

L.tileLayer(
"https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
{

maxZoom:19,

attribution:"© OpenStreetMap"

}
).addTo(map);

let marker =
L.marker(
[16.0667,120.1000],
{
draggable:true
}
).addTo(map);

function updateFields(position){

latitude.value =
position.lat.toFixed(8);

longitude.value =
position.lng.toFixed(8);

googleMap.value =
"https://www.google.com/maps?q="
+
position.lat.toFixed(8)
+
","
+
position.lng.toFixed(8);

}

updateFields(
marker.getLatLng()
);

marker.on(
"dragend",
function(){

updateFields(
marker.getLatLng()
);

}
);

map.on(
"click",
function(e){

marker.setLatLng(
e.latlng
);

updateFields(
e.latlng
);

}
);

marker.bindPopup(
"📍 Tourist Spot Location"
).openPopup();

window.addEventListener(
"resize",
function(){

map.invalidateSize();

}
);

</script>

<script>

document
.querySelector("form")
.addEventListener(
"submit",
function(e){

if(
latitude.value=="" ||
longitude.value==""
){

e.preventDefault();

alert(
"Please pin the tourist spot on the map before saving."
);

return false;

}

});

</script>

<script>

document.addEventListener(
"DOMContentLoaded",
function(){

setTimeout(
function(){

map.invalidateSize();

},
300
);

});

</script>

</body>

</html>