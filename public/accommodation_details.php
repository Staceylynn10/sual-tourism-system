<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";
include "../includes/feedback_setup.php";

if(!isset($_GET['id'])){

    header("Location: accommodation.php");
    exit();

}

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "
    SELECT
        a.*,
        t.spot_name,
        t.location AS spot_location,
        t.category AS spot_category
    FROM accommodations a
    LEFT JOIN tourist_spots t
        ON a.spot_id = t.spot_id
    WHERE a.accommodation_id='$id'
    LIMIT 1
    "
);

if(!$query || mysqli_num_rows($query) == 0){

    header("Location: accommodation.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$images = mysqli_query(
    $conn,
    "
    SELECT image
    FROM accommodations_images
    WHERE accommodation_id='".$row['accommodation_id']."'
    ORDER BY image_id ASC
    "
);

$imageRows = [];

if($images){

    while($img = mysqli_fetch_assoc($images)){

        if(!empty($img['image'])){

            $imageRows[] = $img['image'];

        }

    }

}

if(count($imageRows) == 0 && !empty($row['image'])){

    $imageRows[] = $row['image'];

}

$spotImage = "";

if(!empty($row['spot_id'])){

    $spotImages = mysqli_query(
        $conn,
        "
        SELECT image
        FROM tourist_images
        WHERE spot_id='".intval($row['spot_id'])."'
        ORDER BY image_id ASC
        LIMIT 1
        "
    );

    if($spotImages && mysqli_num_rows($spotImages) > 0){

        $spotImageRow = mysqli_fetch_assoc($spotImages);

        if(!empty($spotImageRow['image'])){

            $spotImage = $spotImageRow['image'];

        }

    }

}

?>


<div class="accommodation-page">

<?php if(count($imageRows) > 0){ ?>

<section class="accommodation-hero">

<img
src="../uploads/<?php echo htmlspecialchars($imageRows[0]); ?>"
class="accommodation-hero-image"
alt="<?php echo htmlspecialchars($row['accommodation_name']); ?>">

<div class="accommodation-hero-overlay"></div>

<div class="accommodation-hero-content">

<div class="hero-inner">

<?php if(!empty($row['category'])){ ?>

<span class="accommodation-category">

<i class="bi bi-building"></i>

<?php echo htmlspecialchars($row['category']); ?>

</span>

<?php } ?>

<h1>

<?php echo htmlspecialchars($row['accommodation_name']); ?>

</h1>

<?php if(!empty($row['barangay'])){ ?>

<p class="accommodation-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['barangay']); ?>,

Sual, Pangasinan

</p>

<?php }elseif(!empty($row['address'])){ ?>

<p class="accommodation-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['address']); ?>,

Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php }else{ ?>

<section class="accommodation-hero">

<div class="no-image">

No Image Available

</div>

<div class="accommodation-hero-overlay"></div>

<div class="accommodation-hero-content">

<div class="hero-inner">

<?php if(!empty($row['category'])){ ?>

<span class="accommodation-category">

<i class="bi bi-building"></i>

<?php echo htmlspecialchars($row['category']); ?>

</span>

<?php } ?>

<h1>

<?php echo htmlspecialchars($row['accommodation_name']); ?>

</h1>

<?php if(!empty($row['barangay'])){ ?>

<p class="accommodation-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['barangay']); ?>,

Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php } ?>

<div class="accommodation-wrapper">

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-file-text-fill"></i>

</div>

<h2>

About

</h2>

</div>

<div class="about-content">

<?php if(!empty($row['description'])){ ?>

<p class="description-text">

<?php echo nl2br(htmlspecialchars($row['description'])); ?>

</p>

<?php }else{ ?>

<p class="description-text">

No description is currently available for this accommodation.

</p>

<?php } ?>

</div>

</div>

<?php if(!empty($row['spot_id']) && !empty($row['spot_name'])){ ?>

<div class="main-grid">

<div>

<div class="content-card accommodation-info-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-info-circle-fill"></i>

</div>

<h2>

Information

</h2>

</div>

<div class="info-content">

<div class="info-grid">

<?php if(!empty($row['barangay'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<div class="info-text">

<strong>

Location

</strong>

<span>

<?php echo htmlspecialchars($row['barangay']); ?>,

Sual, Pangasinan

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['address'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-house-fill"></i>

</div>

<div class="info-text">

<strong>

Address

</strong>

<span>

<?php echo htmlspecialchars($row['address']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['contact'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-telephone-fill"></i>

</div>

<div class="info-text">

<strong>

Contact

</strong>

<span>

<?php echo htmlspecialchars($row['contact']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['operating_hours'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-clock-fill"></i>

</div>

<div class="info-text">

<strong>

Operating Hours

</strong>

<span>

<?php echo htmlspecialchars($row['operating_hours']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['status'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-check-circle-fill"></i>

</div>

<div class="info-text">

<strong>

Status

</strong>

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

<?php if(!empty($row['spot_name'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-pin-map-fill"></i>

</div>

<div class="info-text">

<strong>

Related Tourist Spot

</strong>

<span>

<?php echo htmlspecialchars($row['spot_name']); ?>

</span>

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

</div>

<div>

<div class="content-card related-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<h2>

Related Tourist Spot

</h2>

</div>

<div class="related-content">

<?php if(!empty($spotImage)){ ?>

<img
src="../uploads/<?php echo htmlspecialchars($spotImage); ?>"
class="related-image"
alt="<?php echo htmlspecialchars($row['spot_name']); ?>">

<?php }else{ ?>

<div class="related-placeholder">

<i class="bi bi-image"></i>

</div>

<?php } ?>

<div class="related-body">

<span class="related-category">

<i class="bi bi-geo-alt-fill"></i>

<?php

echo !empty($row['spot_category'])
    ? htmlspecialchars($row['spot_category'])
    : "Tourist Spot";

?>

</span>

<h3>

<?php echo htmlspecialchars($row['spot_name']); ?>

</h3>

<p>

<i class="bi bi-geo-alt-fill"></i>

<?php

echo !empty($row['spot_location'])
    ? htmlspecialchars($row['spot_location'])
    : "Sual, Pangasinan";

?>

</p>

<a
href="tourist_spots_details.php?id=<?php echo intval($row['spot_id']); ?>"
class="related-button">

<i class="bi bi-geo-alt-fill"></i>

View Tourist Spot

<i class="bi bi-arrow-right"></i>

</a>

</div>

</div>

</div>

</div>

</div>

<?php }else{ ?>

<div class="content-card accommodation-info-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-info-circle-fill"></i>

</div>

<h2>

Information

</h2>

</div>

<div class="info-content">

<div class="info-grid">

<?php if(!empty($row['barangay'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<div class="info-text">

<strong>

Location

</strong>

<span>

<?php echo htmlspecialchars($row['barangay']); ?>,

Sual, Pangasinan

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['address'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-house-fill"></i>

</div>

<div class="info-text">

<strong>

Address

</strong>

<span>

<?php echo htmlspecialchars($row['address']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['contact'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-telephone-fill"></i>

</div>

<div class="info-text">

<strong>

Contact

</strong>

<span>

<?php echo htmlspecialchars($row['contact']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['operating_hours'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-clock-fill"></i>

</div>

<div class="info-text">

<strong>

Operating Hours

</strong>

<span>

<?php echo htmlspecialchars($row['operating_hours']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['status'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-check-circle-fill"></i>

</div>

<div class="info-text">

<strong>

Status

</strong>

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

<?php if(!empty($row['spot_name'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-pin-map-fill"></i>

</div>

<div class="info-text">

<strong>

Related Tourist Spot

</strong>

<span>

<?php echo htmlspecialchars($row['spot_name']); ?>

</span>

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

<div class="content-card gallery-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-images"></i>

</div>

<h2>

Gallery

</h2>

</div>

<div class="gallery-content">

<div class="gallery-grid">

<?php foreach($imageRows as $image){ ?>

<img
src="../uploads/<?php echo htmlspecialchars($image); ?>"
class="gallery-item"
alt="<?php echo htmlspecialchars($row['accommodation_name']); ?>">

<?php } ?>

</div>

</div>

</div>

<?php } ?>

<div class="back-area">

<a
href="accommodation.php"
class="back-button">

<i class="bi bi-arrow-left"></i>

Back to Accommodations

</a>

</div>

</div>

</div>

<?php $feedbackType = 'Accommodation'; $feedbackItemId = (int)$row["accommodation_id"]; $feedbackItemName = $row["accommodation_name"]; include "../includes/item_feedback.php"; ?>

<?php include "../includes/public_footer.php"; ?>

</body>
</html>
