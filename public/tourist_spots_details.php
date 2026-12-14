<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";
include "../includes/feedback_setup.php";

if(!isset($_GET['id'])){

    header("Location: tourist_spots.php");
    exit();

}

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "
    SELECT *
    FROM tourist_spots
    WHERE spot_id='$id'
    LIMIT 1
    "
);

if(!$query || mysqli_num_rows($query) == 0){

    header("Location: tourist_spots.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$imageRows = [];

if(!empty($row['image'])){

    $imageRows[] = [
        'image' => $row['image']
    ];

}

$images = mysqli_query(
    $conn,
    "
    SELECT *
    FROM tourist_images
    WHERE spot_id='".$row['spot_id']."'
    ORDER BY image_id ASC
    "
);

if($images){

    while($img = mysqli_fetch_assoc($images)){

        if(!empty($img['image'])){

            $exists = false;

            foreach($imageRows as $existing){

                if($existing['image'] === $img['image']){
                    $exists = true;
                    break;
                }

            }

            if(!$exists){
                $imageRows[] = $img;
            }

        }

    }

}

$activityCount = 0;

$activityQuery = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM activities
    WHERE spot_id='".$row['spot_id']."'
    AND status='Open'
    "
);

if($activityQuery){

    $activityData = mysqli_fetch_assoc($activityQuery);
    $activityCount = intval($activityData['total']);

}

$accommodationCount = 0;

$accommodationQuery = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM accommodations
    WHERE spot_id='".$row['spot_id']."'
    AND status='Open'
    "
);

if($accommodationQuery){

    $accommodationData = mysqli_fetch_assoc($accommodationQuery);
    $accommodationCount = intval($accommodationData['total']);

}

?>

<div class="spot-page">

<?php if(count($imageRows) > 0){ ?>

<section class="spot-hero">

<img
src="../uploads/<?php echo htmlspecialchars($imageRows[0]['image']); ?>"
class="spot-hero-image"
alt="<?php echo htmlspecialchars($row['spot_name']); ?>">

<div class="spot-hero-overlay"></div>

<div class="spot-hero-content">

<div class="hero-inner">

<?php if(!empty($row['category'])){ ?>

<span class="spot-category">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['category']); ?>

</span>

<?php } ?>

<h1>

<?php echo htmlspecialchars($row['spot_name']); ?>

</h1>

<?php if(!empty($row['location'])){ ?>

<p class="spot-location">

📍 <?php echo htmlspecialchars($row['location']); ?>, Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php }else{ ?>

<section class="spot-hero">

<div class="no-image">

No Image Available

</div>

<div class="spot-hero-overlay"></div>

<div class="spot-hero-content">

<div class="hero-inner">

<?php if(!empty($row['category'])){ ?>

<span class="spot-category">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['category']); ?>

</span>

<?php } ?>

<h1>

<?php echo htmlspecialchars($row['spot_name']); ?>

</h1>

<?php if(!empty($row['location'])){ ?>

<p class="spot-location">

📍 <?php echo htmlspecialchars($row['location']); ?>, Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php } ?>

<div class="spot-wrapper">

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-file-text-fill"></i>

</div>

<h2>About This Destination</h2>

</div>

<div class="about-content">

<?php if(!empty($row['description'])){ ?>

<p class="description-text">

<?php echo nl2br(htmlspecialchars($row['description'])); ?>

</p>

<?php }else{ ?>

<p class="description-text">

No description is currently available for this destination.

</p>

<?php } ?>

</div>

</div>

<div class="main-grid">

<div>

<?php if(!empty($row['contact']) || !empty($row['opening_hours']) || !empty($row['entrance_fee']) || !empty($row['status']) || !empty($row['location'])){ ?>

<div class="content-card visitor-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-info-circle-fill"></i>

</div>

<h2>Visitor Information</h2>

</div>

<div class="visitor-content">

<div class="visitor-grid">

<?php if(!empty($row['location'])){ ?>

<div class="visitor-item">

<div class="visitor-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<div class="visitor-text">

<strong>Location</strong>

<span>

<?php echo htmlspecialchars($row['location']); ?>, Sual, Pangasinan

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['contact'])){ ?>

<div class="visitor-item">

<div class="visitor-icon">

<i class="bi bi-telephone-fill"></i>

</div>

<div class="visitor-text">

<strong>Contact</strong>

<span>

<?php echo htmlspecialchars($row['contact']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['opening_hours'])){ ?>

<div class="visitor-item">

<div class="visitor-icon">

<i class="bi bi-clock-fill"></i>

</div>

<div class="visitor-text">

<strong>Opening Hours</strong>

<span>

<?php echo htmlspecialchars($row['opening_hours']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['entrance_fee'])){ ?>

<div class="visitor-item">

<div class="visitor-icon">

<i class="bi bi-cash-coin"></i>

</div>

<div class="visitor-text">

<strong>Entrance Fee</strong>

<span>

<?php echo htmlspecialchars($row['entrance_fee']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['status'])){ ?>

<div class="visitor-item">

<div class="visitor-icon">

<i class="bi bi-check-circle-fill"></i>

</div>

<div class="visitor-text">

<strong>Status</strong>

<?php if($row['status'] == "Open"){ ?>

<span class="status-open">

Open

</span>

<?php }else{ ?>

<span class="status-closed">

Closed

</span>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

<?php if(!empty($row['google_map'])){ ?>

<a
href="<?php echo htmlspecialchars($row['google_map']); ?>"
target="_blank"
rel="noopener noreferrer"
class="maps-button">

<i class="bi bi-map-fill"></i>

View on Google Maps

<i class="bi bi-arrow-right"></i>

</a>

<?php } ?>

</div>

</div>

<?php } ?>

<?php if(count($imageRows) > 1){ ?>

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-images"></i>

</div>

<h2>Gallery</h2>

</div>

<div class="gallery-content">

<div class="gallery-grid">

<?php foreach($imageRows as $galleryImage){ ?>

<img
src="../uploads/<?php echo htmlspecialchars($galleryImage['image']); ?>"
class="gallery-item"
alt="<?php echo htmlspecialchars($row['spot_name']); ?>">

<?php } ?>

</div>

</div>

</div>

<?php } ?>

</div>

<div>

<div class="content-card activities-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-compass-fill"></i>

</div>

<h2>Activities</h2>

</div>

<div class="activity-content">

<div class="activity-summary">

<p>

Discover all the exciting activities available at

<strong><?php echo htmlspecialchars($row['spot_name']); ?></strong>.

<?php if($activityCount > 0){ ?>

<span class="activity-count">

There are <?php echo $activityCount; ?> available activities.

</span>

<?php } ?>

</p>

<a
href="activities.php?spot_id=<?php echo $row['spot_id']; ?>"
class="activities-button">

<i class="bi bi-bicycle"></i>

View All Activities

<i class="bi bi-arrow-right"></i>

</a>

</div>

</div>

</div>

<div class="content-card accommodation-card-wrapper">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-house-heart-fill"></i>

</div>

<h2>Nearby Accommodations</h2>

</div>

<div class="activity-content">

<div class="accommodation-box">

<p>

Find comfortable accommodations near this tourist destination.

<?php if($accommodationCount > 0){ ?>

<span class="accommodation-count">

There are <?php echo $accommodationCount; ?> available accommodations.

</span>

<?php } ?>

</p>

<a
href="nearby_places.php?spot_id=<?php echo $row['spot_id']; ?>"
class="accommodation-button">

<i class="bi bi-house-heart-fill"></i>

View Nearby Accommodations

<i class="bi bi-arrow-right"></i>

</a>

</div>

</div>

</div>

</div>

</div>

<div class="back-area">

<a
href="tourist_spots.php"
class="back-button">

<i class="bi bi-arrow-left"></i>

Back to Tourist Spots

</a>

</div>

</div>

</div>

<?php $feedbackType = 'Tourist Spot'; $feedbackItemId = (int)$row["spot_id"]; $feedbackItemName = $row["spot_name"]; include "../includes/item_feedback.php"; ?>

<?php include "../includes/public_footer.php"; ?>

</body>
</html>