<?php
include "../../includes/session.php";
include "../../includes/db.php";

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM events WHERE event_id='$id'");

if(!$query || mysqli_num_rows($query) == 0){
    header("Location:index.php");
    exit();
}

$row = mysqli_fetch_assoc($query);
$contentType = !empty($row['content_type']) ? $row['content_type'] : 'Event';

$imagesQuery = mysqli_query($conn, "SELECT * FROM event_images WHERE event_id='$id' ORDER BY image_id ASC");
$existingImages = [];
while($imageRow = mysqli_fetch_assoc($imagesQuery)){
    $existingImages[] = $imageRow;
}
$existingCount = count($existingImages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event or Announcement</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">
</head>
<body>
<?php include "../../includes/sidebar.php"; ?>
<div class="main-content">
<?php include "../../includes/topbar.php"; ?>
<div class="container mt-4">

<div class="mb-4">
<h2 class="fw-bold text-primary">📢 Edit Event or Announcement</h2>
<p class="text-muted">Update the selected tourism-related content.</p>
</div>

<div class="card shadow border-0 rounded-4">
<div class="card-header bg-danger text-white py-3 rounded-top-4">
<h4 class="mb-0">Content Information</h4>
</div>
<div class="card-body p-4">

<form action="update.php" method="POST" enctype="multipart/form-data" id="contentForm">
<input type="hidden" name="event_id" value="<?php echo $row['event_id']; ?>">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Content Type</label>
<select name="content_type" id="contentType" class="form-select" required>
<option value="Event" <?php echo $contentType === 'Event' ? 'selected' : ''; ?>>Event</option>
<option value="Announcement" <?php echo $contentType === 'Announcement' ? 'selected' : ''; ?>>Announcement</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold" id="titleLabel">Event Name</label>
<input type="text" name="event_name" class="form-control" value="<?php echo htmlspecialchars($row['event_name']); ?>" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Category</label>
<select name="category" id="category" class="form-select" required></select>
</div>

<div class="col-12 mb-3">
<label class="form-label fw-semibold">Description</label>
<textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($row['description']); ?></textarea>
</div>

<div id="eventFields" class="row">
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Venue</label>
<input type="text" name="venue" id="venue" class="form-control" value="<?php echo htmlspecialchars($row['venue']); ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Barangay</label>
<select name="barangay" id="barangay" class="form-select">
<option value="">Select Barangay</option>
<?php
$barangays = ['Baybay Norte','Baybay Sur','Bolaoen','Cabalitian','Calumbuyan','Camagsingalan','Caoayan','Capantolan','Macaycayawan','Paitan East','Paitan West','Pangascasan','Poblacion','Santo Domingo','Seselangen','Sioasio East','Sioasio West','Victoria'];
foreach($barangays as $barangayOption):
?>
<option value="<?php echo htmlspecialchars($barangayOption); ?>" <?php echo $row['barangay'] === $barangayOption ? 'selected' : ''; ?>><?php echo htmlspecialchars($barangayOption); ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Event Date</label>
<input type="date" name="event_date" id="eventDate" class="form-control" value="<?php echo htmlspecialchars($row['event_date']); ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Start Time</label>
<input type="time" name="start_time" id="startTime" class="form-control" value="<?php echo htmlspecialchars($row['start_time']); ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">End Time</label>
<input type="time" name="end_time" id="endTime" class="form-control" value="<?php echo htmlspecialchars($row['end_time']); ?>">
</div>
</div>

<div class="col-md-6 mb-4">
<label class="form-label fw-semibold">Status</label>
<select name="status" id="status" class="form-select" required></select>
</div>

<div class="col-12 mb-4">
<label class="form-label fw-semibold" id="imagesLabel">Current Images</label>
<div class="row g-3 mt-1">
<?php if($existingCount > 0): ?>
<?php foreach($existingImages as $image): ?>
<div class="col-md-3 col-sm-6" id="image-<?php echo $image['image_id']; ?>">
<div class="card border rounded-3 overflow-hidden">
<img src="../../uploads/<?php echo htmlspecialchars($image['image']); ?>" style="width:100%;height:160px;object-fit:cover;">
<div class="p-2">
<button type="button" class="btn btn-danger btn-sm w-100" onclick="deleteImage(<?php echo $image['image_id']; ?>)">🗑 Delete</button>
</div>
</div>
</div>
<?php endforeach; ?>
<?php else: ?>
<div class="col-12"><p class="text-muted">No images uploaded.</p></div>
<?php endif; ?>
</div>
</div>

<div class="col-12 mb-4">
<label class="form-label fw-semibold">Add More Images</label>
<input type="file" name="images[]" id="contentImages" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
<small class="text-muted" id="imageHelp">Existing images will be kept.</small>
<div id="imageError" class="text-danger mt-2" style="display:none;"></div>
</div>

</div>

<div class="d-flex gap-2">
<button type="submit" name="update" class="btn btn-success px-4">💾 Update</button>
<a href="index.php" class="btn btn-secondary px-4">Cancel</a>
</div>
</form>
</div>
</div>
</div>
</div>

<script>
let existingCount = <?php echo $existingCount; ?>;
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
const imageError = document.getElementById('imageError');
const savedCategory = <?php echo json_encode($row['category']); ?>;
const savedStatus = <?php echo json_encode($row['status']); ?>;

function setOptions(select, options, selected){
    select.innerHTML = '';
    options.forEach(option => {
        const el = document.createElement('option');
        el.value = option;
        el.textContent = option;
        if(option === selected){ el.selected = true; }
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
        setOptions(category, ['Official Announcement','Advisory','Notice','Tourism Update','Other'], savedCategory);
        setOptions(status, ['Published','Hidden'], savedStatus);
        imageError.dataset.minimum = '1';
    }else{
        titleLabel.textContent = 'Event Name';
        eventFields.style.display = '';
        venue.required = true;
        barangay.required = true;
        eventDate.required = true;
        startTime.required = true;
        endTime.required = true;
        setOptions(category, ['Festival','Competition','Seminar','Training','Tourism Program','Community Event','Other'], savedCategory);
        setOptions(status, ['Upcoming','Ongoing','Finished'], savedStatus);
        imageError.dataset.minimum = '2';
    }
}

contentType.addEventListener('change', updateForm);
updateForm();

function deleteImage(imageId){
    if(!confirm('Are you sure you want to delete this image?')) return;

    fetch('delete_image.php?id=' + imageId)
    .then(response => response.text())
    .then(data => {
        if(data.trim() === 'success'){
            const imageElement = document.getElementById('image-' + imageId);
            if(imageElement) imageElement.remove();
            existingCount--;
        }else{
            alert(data);
        }
    })
    .catch(() => alert('Something went wrong.'));
}

document.getElementById('contentForm').addEventListener('submit', function(e){
    if(contentType.value === 'Event' && startTime.value && endTime.value && endTime.value <= startTime.value){
        e.preventDefault();
        alert('End time must be later than start time.');
        return;
    }

    const minimum = contentType.value === 'Event' ? 2 : 1;
    const total = existingCount + images.files.length;

    if(total < minimum){
        e.preventDefault();
        imageError.textContent = 'Please keep at least ' + minimum + ' image' + (minimum > 1 ? 's.' : '.');
        imageError.style.display = 'block';
        images.focus();
        return;
    }

    imageError.style.display = 'none';
});
</script>
</body>
</html>
