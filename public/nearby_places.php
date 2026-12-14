<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

if(!isset($_GET['spot_id'])){

    header("Location: tourist_spots.php");
    exit();

}

$spot_id = intval($_GET['spot_id']);

$spotQuery = mysqli_query(
    $conn,
    "
    SELECT *
    FROM tourist_spots
    WHERE spot_id='$spot_id'
    AND status='Open'
    LIMIT 1
    "
);

if(!$spotQuery || mysqli_num_rows($spotQuery) == 0){

    header("Location: tourist_spots.php");
    exit();

}

$spot = mysqli_fetch_assoc($spotQuery);

$accommodations = mysqli_query(
    $conn,
    "
    SELECT *
    FROM accommodations
    WHERE spot_id='$spot_id'
    AND status='Open'
    ORDER BY accommodation_name ASC
    "
);

?>

<style>

.nearby-page {
    background: #fff8f8;
    min-height: 100vh;
    padding: 60px 0 80px;
}

.nearby-header {
    text-align: center;
    margin-bottom: 45px;
}

.nearby-header h1 {
    color: #d94a4f;
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 10px;
}

.nearby-header p {
    color: #777;
    font-size: 16px;
}

.nearby-card {
    background: #fff;
    border-radius: 22px;
    overflow: hidden;
    height: 100%;
    min-height: 470px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 8px 28px rgba(0,0,0,.07);
    border: 1px solid #f3dddd;
    transition: .3s;
}

.nearby-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(217,74,79,.14);
}

.nearby-card-image {
    width: 100%;
    height: 240px;
    min-height: 240px;
    object-fit: cover;
    display: block;
}

.nearby-card-body {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.nearby-card-body h3 {
    color: #d94a4f;
    font-weight: 800;
    margin-bottom: 12px;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.nearby-category {
    display: inline-block;
    width: fit-content;
    background: #fff0f0;
    color: #d94a4f;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 15px;
}

.nearby-location {
    color: #555;
    font-size: 15px;
    margin-bottom: 0;
    overflow-wrap: anywhere;
}

.nearby-button {
    display: inline-block;
    background: #d94a4f;
    color: #fff;
    padding: 11px 20px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    margin-top: auto;
    transition: .3s;
}

.nearby-button:hover {
    background: #c83f44;
    color: #fff;
}

.no-nearby {
    background: #fff;
    border-radius: 22px;
    padding: 50px 30px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,.06);
}

.no-nearby h4 {
    color: #d94a4f;
    font-weight: 700;
}

.no-nearby p {
    color: #777;
}

.back-button {
    display: inline-block;
    color: #d94a4f;
    border: 2px solid #d94a4f;
    padding: 11px 22px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: .3s;
}

.back-button:hover {
    background: #d94a4f;
    color: #fff;
}

@media(max-width: 768px){

    .nearby-header h1 {
        font-size: 34px;
    }

    .nearby-card {
        min-height: 450px;
    }

    .nearby-card-image {
        height: 220px;
        min-height: 220px;
    }

}

</style>

<section class="nearby-page">

<div class="container">

<div class="nearby-header">

<h1>
🏨 Nearby Accommodations
</h1>

<p>
Accommodations near
<strong>
<?php echo htmlspecialchars($spot['spot_name']); ?>
</strong>
</p>

</div>

<div class="row g-4">

<?php if($accommodations && mysqli_num_rows($accommodations) > 0){ ?>

<?php while($accommodation = mysqli_fetch_assoc($accommodations)){ ?>

<?php

$accommodationId =
    intval($accommodation['accommodation_id']);

$imageQuery = mysqli_query(
    $conn,
    "
    SELECT image
    FROM accommodations_images
    WHERE accommodation_id='$accommodationId'
    ORDER BY image_id ASC
    LIMIT 1
    "
);

$accommodationImage = "";

if(
    $imageQuery &&
    mysqli_num_rows($imageQuery) > 0
){

    $imageRow =
        mysqli_fetch_assoc($imageQuery);

    if(!empty($imageRow['image'])){

        $accommodationImage =
            $imageRow['image'];

    }

}

if(
    $accommodationImage == "" &&
    !empty($accommodation['image'])
){

    $accommodationImage =
        $accommodation['image'];

}

?>

<div class="col-lg-4 col-md-6 d-flex">

<div class="nearby-card w-100">

<?php if($accommodationImage != ""){ ?>

<img
src="../uploads/<?php echo htmlspecialchars($accommodationImage); ?>"
class="nearby-card-image"
alt="<?php echo htmlspecialchars($accommodation['accommodation_name']); ?>">

<?php }else{ ?>

<div class="nearby-card-image d-flex align-items-center justify-content-center bg-light text-muted">

<i class="bi bi-building fs-1"></i>

</div>

<?php } ?>

<div class="nearby-card-body">

<?php if(!empty($accommodation['category'])){ ?>

<span class="nearby-category">

<i class="bi bi-building"></i>

<?php echo htmlspecialchars($accommodation['category']); ?>

</span>

<?php } ?>

<h3>

<?php echo htmlspecialchars($accommodation['accommodation_name']); ?>

</h3>

<?php if(!empty($accommodation['barangay'])){ ?>

<p class="nearby-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($accommodation['barangay']); ?>,
Sual, Pangasinan

</p>

<?php }elseif(!empty($accommodation['address'])){ ?>

<p class="nearby-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($accommodation['address']); ?>,
Sual, Pangasinan

</p>

<?php } ?>

<a
href="accommodation_details.php?id=<?php echo $accommodationId; ?>"
class="nearby-button w-100 text-center">

View Accommodation

<i class="bi bi-arrow-right"></i>

</a>

</div>

</div>

</div>

<?php } ?>

<?php }else{ ?>

<div class="col-12">

<div class="no-nearby">

<h4>
No Nearby Accommodations Available
</h4>

<p>
There are currently no accommodations connected to this tourist spot.
</p>

</div>

</div>

<?php } ?>

</div>

<div class="text-center mt-5">

<a
href="tourist_spots_details.php?id=<?php echo $spot_id; ?>"
class="back-button">

<i class="bi bi-arrow-left"></i>

Back to <?php echo htmlspecialchars($spot['spot_name']); ?>

</a>

</div>

</div>

</section>

<?php include "../includes/public_footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>