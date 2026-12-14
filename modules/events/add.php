<?php
include "../../includes/session.php";
include "../../includes/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Event or Announcement</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">
</head>
<body>
<?php include "../../includes/sidebar.php"; ?>
<div class="main-content">
<?php include "../../includes/topbar.php"; ?>
<div class="container mt-4">

<div class="mb-4">
<h2 class="fw-bold text-primary">📢 Add Event or Announcement</h2>
<p class="text-muted">Add a tourism-related event or official announcement to the system.</p>
</div>

<div class="card shadow border-0 rounded-4">
<div class="card-header bg-primary text-white py-3 rounded-top-4">
<h4 class="mb-0">Content Information</h4>
</div>
<div class="card-body p-4">

<form action="save.php" method="POST" enctype="multipart/form-data" id="contentForm">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Content Type</label>
<select name="content_type" id="contentType" class="form-select" required>
<option value="Event">Event</option>
<option value="Announcement">Announcement</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold" id="titleLabel">Event Name</label>
<input type="text" name="event_name" class="form-control" placeholder="Enter event name" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Category</label>
<select name="category" id="category" class="form-select" required></select>
</div>

<div class="col-12 mb-3">
<label class="form-label fw-semibold">Description</label>
<textarea name="description" class="form-control" rows="5" placeholder="Enter details..." required></textarea>
</div>

<div id="eventFields" class="row">

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Venue</label>
<input type="text" name="venue" id="venue" class="form-control" placeholder="Enter event venue">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Barangay</label>
<select name="barangay" id="barangay" class="form-select">
<option value="">Select Barangay</option>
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

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Event Date</label>
<input type="date" name="event_date" id="eventDate" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Start Time</label>
<input type="time" name="start_time" id="startTime" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">End Time</label>
<input type="time" name="end_time" id="endTime" class="form-control">
</div>

</div>

<div class="col-md-6 mb-4">
<label class="form-label fw-semibold">Status</label>
<select name="status" id="status" class="form-select" required></select>
</div>

<div class="col-12 mb-4">
<label class="form-label fw-semibold" id="imagesLabel">Event Images</label>
<input type="file" name="images[]" id="contentImages" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple required>
<small class="text-muted" id="imageHelp">Select at least 2 images. You can select as many images as you want.</small>
<div id="imageError" class="text-danger mt-2" style="display:none;"></div>
</div>

</div>

<div class="d-flex gap-2">
<button type="submit" name="save" class="btn btn-success px-4">💾 Save</button>
<a href="index.php" class="btn btn-secondary px-4">Cancel</a>
</div>

</form>
</div>
</div>
</div>
</div>

<script>
const contentType = document.getElementById('contentType');
const eventFields = document.getElementById('eventFields');
const titleLabel = document.getElementById('titleLabel');
const category = document.getElementById('category');
const status = document.getElementById('status');
const venue = document.getElementById('venue');
const barangay = document.getElementById('barangay');
const eventDate = document.getElementById('eventDate');
const startTime = document.getElementById('startTime');
const endTime = document.getElementById('endTime');
const images = document.getElementById('contentImages');
const imagesLabel = document.getElementById('imagesLabel');
const imageHelp = document.getElementById('imageHelp');
const imageError = document.getElementById('imageError');

function setOptions(select, options){
    select.innerHTML = '';
    options.forEach(option => {
        const el = document.createElement('option');
        el.value = option;
        el.textContent = option;
        select.appendChild(el);
    });
}

function updateForm(){
    const announcement = contentType.value === 'Announcement';

    if(announcement){
        titleLabel.textContent = 'Announcement Title';
        eventFields.style.display = 'none';
        venue.required = false;
        barangay.required = false;
        eventDate.required = false;
        startTime.required = false;
        endTime.required = false;
        setOptions(category, ['Official Announcement','Advisory','Notice','Tourism Update','Other']);
        setOptions(status, ['Published','Hidden']);
        imagesLabel.textContent = 'Announcement Images';
        imageHelp.textContent = 'Select at least 1 image. You can select more if needed.';
    }else{
        titleLabel.textContent = 'Event Name';
        eventFields.style.display = '';
        venue.required = true;
        barangay.required = true;
        eventDate.required = true;
        startTime.required = true;
        endTime.required = true;
        setOptions(category, ['Festival','Competition','Seminar','Training','Tourism Program','Community Event','Other']);
        setOptions(status, ['Upcoming','Ongoing','Finished']);
        imagesLabel.textContent = 'Event Images';
        imageHelp.textContent = 'Select at least 2 images. You can select as many images as you want.';
    }
}

contentType.addEventListener('change', updateForm);
updateForm();

document.getElementById('contentForm').addEventListener('submit', function(e){
    if(contentType.value === 'Event'){
        if(startTime.value && endTime.value && endTime.value <= startTime.value){
            e.preventDefault();
            alert('End time must be later than start time.');
            return;
        }
    }

    const minimum = contentType.value === 'Event' ? 2 : 1;

    if(images.files.length < minimum){
        e.preventDefault();
        imageError.textContent = 'Please select at least ' + minimum + ' image' + (minimum > 1 ? 's.' : '.');
        imageError.style.display = 'block';
        images.focus();
        return;
    }

    imageError.style.display = 'none';
});
</script>
</body>
</html>
