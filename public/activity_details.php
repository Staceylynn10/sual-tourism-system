<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";
include "../includes/feedback_setup.php";

if(!isset($_GET['id'])){

    header("Location: activities.php");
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
        t.category AS spot_category,
        t.google_map AS spot_google_map
    FROM activities a
    LEFT JOIN tourist_spots t
        ON a.spot_id = t.spot_id
    WHERE a.activity_id='$id'
    LIMIT 1
    "
);

if(!$query || mysqli_num_rows($query) == 0){

    header("Location: activities.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$images = mysqli_query(
    $conn,
    "
    SELECT image
    FROM activity_images
    WHERE activity_id='".$row['activity_id']."'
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


<div class="activity-page">

<?php if(count($imageRows) > 0){ ?>

<section class="activity-hero">

<img
src="../uploads/<?php echo htmlspecialchars($imageRows[0]); ?>"
class="activity-hero-image"
alt="<?php echo htmlspecialchars($row['activity_name']); ?>">

<div class="activity-hero-overlay"></div>

<div class="activity-hero-content">

<div class="activity-hero-inner">

<span class="activity-category">

<i class="bi bi-bicycle"></i>

<?php
echo !empty($row['category'])
    ? htmlspecialchars($row['category'])
    : "Activity";
?>

</span>

<h1>

<?php echo htmlspecialchars($row['activity_name']); ?>

</h1>

<?php if(!empty($row['spot_name'])){ ?>

<p class="activity-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['spot_name']); ?>,
Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php }else{ ?>

<section class="activity-hero">

<div class="no-image">

No Image Available

</div>

<div class="activity-hero-overlay"></div>

<div class="activity-hero-content">

<div class="activity-hero-inner">

<span class="activity-category">

<i class="bi bi-bicycle"></i>

<?php
echo !empty($row['category'])
    ? htmlspecialchars($row['category'])
    : "Activity";
?>

</span>

<h1>

<?php echo htmlspecialchars($row['activity_name']); ?>

</h1>

<?php if(!empty($row['spot_name'])){ ?>

<p class="activity-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['spot_name']); ?>,
Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php } ?>

<div class="activity-wrapper">

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-file-text-fill"></i>

</div>

<h2>
About This Activity
</h2>

</div>

<div class="about-content">

<?php if(!empty($row['description'])){ ?>

<p class="description-text">

<?php echo nl2br(htmlspecialchars($row['description'])); ?>

</p>

<?php }else{ ?>

<p class="description-text">

No description is currently available for this activity.

</p>

<?php } ?>

</div>

</div>

<?php if(!empty($row['spot_id']) && !empty($row['spot_name'])){ ?>

<div class="main-grid">

<div>

<div class="content-card activity-info-card">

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

<?php if(!empty($row['spot_name'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<div class="info-text">

<strong>
Tourist Spot
</strong>

<span>

<?php echo htmlspecialchars($row['spot_name']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['duration'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-clock-fill"></i>

</div>

<div class="info-text">

<strong>
Duration
</strong>

<span>

<?php echo htmlspecialchars($row['duration']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['price'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-cash-coin"></i>

</div>

<div class="info-text">

<strong>
Price
</strong>

<span>

<?php echo htmlspecialchars($row['price']); ?>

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

</div>

<?php if(!empty($row['spot_google_map'])){ ?>

<a
href="<?php echo htmlspecialchars($row['spot_google_map']); ?>"
target="_blank"
rel="noopener noreferrer"
class="maps-button">

<i class="bi bi-map-fill"></i>

View Tourist Spot on Google Maps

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

<div class="content-card activity-info-card">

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

<?php if(!empty($row['spot_name'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<div class="info-text">

<strong>
Tourist Spot
</strong>

<span>

<?php echo htmlspecialchars($row['spot_name']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['duration'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-clock-fill"></i>

</div>

<div class="info-text">

<strong>
Duration
</strong>

<span>

<?php echo htmlspecialchars($row['duration']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['price'])){ ?>

<div class="info-item">

<div class="info-icon">

<i class="bi bi-cash-coin"></i>

</div>

<div class="info-text">

<strong>
Price
</strong>

<span>

<?php echo htmlspecialchars($row['price']); ?>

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

</div>

<?php if(!empty($row['spot_google_map'])){ ?>

<a
href="<?php echo htmlspecialchars($row['spot_google_map']); ?>"
target="_blank"
rel="noopener noreferrer"
class="maps-button">

<i class="bi bi-map-fill"></i>

View Tourist Spot on Google Maps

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
alt="<?php echo htmlspecialchars($row['activity_name']); ?>">

<?php } ?>

</div>

</div>

</div>

<?php } ?>

<div class="back-area">

<a
href="activities.php"
class="back-button">

<i class="bi bi-arrow-left"></i>

Back to Activities

</a>

</div>

</div>

</div>

<?php $feedbackType = 'Activity'; $feedbackItemId = (int)$row["activity_id"]; $feedbackItemName = $row["activity_name"]; include "../includes/item_feedback.php"; ?>

<?php include "../includes/public_footer.php"; ?>

</body>
</html>