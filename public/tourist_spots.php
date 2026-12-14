<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

$bannerImage = "sual-tourist-bannerpic.jpg";
$pageTitle = "Explore Tourist Spots";
$pageSubtitle = "Discover the breathtaking destinations waiting for you in Sual.";

include "../includes/page_banner.php";

?>

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5" data-aos="fade-up">

            <span class="tour-category">
                <i class="bi bi-geo-alt-fill"></i>
                Tourist Destinations
            </span>

            <h2 class="fw-bold mt-3">
                Discover Amazing Destinations
            </h2>

            <p class="text-muted mx-auto" style="max-width: 700px;">
                Explore beaches, nature, historical sites, and scenic places
                that make Sual a wonderful destination.
            </p>

        </div>

        <div class="row g-4">

            <?php

            $query = mysqli_query(
                $conn,
                "SELECT *
                 FROM tourist_spots
                 WHERE status='Open'
                 ORDER BY spot_name ASC"
            );

            if ($query && mysqli_num_rows($query) > 0) {

                while ($row = mysqli_fetch_assoc($query)) {

                    $spotId = intval($row['spot_id']);
                    $spotImage = !empty($row['image']) ? $row['image'] : "";

                    if($spotImage == ""){

                        $imageQuery = mysqli_query(
                            $conn,
                            "
                            SELECT image
                            FROM tourist_images
                            WHERE spot_id='$spotId'
                            ORDER BY image_id ASC
                            LIMIT 1
                            "
                        );

                        if($imageQuery && mysqli_num_rows($imageQuery) > 0){

                            $imageRow = mysqli_fetch_assoc($imageQuery);

                            if(!empty($imageRow['image'])){
                                $spotImage = $imageRow['image'];
                            }

                        }

                    }

            ?>

       <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="tour-card">

                    <div class="tour-card-image-wrapper">

                        <?php if (!empty($spotImage)) { ?>

                            <img
                                src="../uploads/<?php echo htmlspecialchars($spotImage); ?>"
                                class="tour-card-img"
                                alt="<?php echo htmlspecialchars($row['spot_name']); ?>">

                        <?php } else { ?>

                            <img
                                src="https://placehold.co/600x400?text=No+Image"
                                class="tour-card-img"
                                alt="No image available">

                        <?php } ?>

                    </div>

                    <div class="tour-card-body">

                        <span class="tour-category">

                            <i class="bi bi-geo-alt-fill"></i>

                            <?php echo htmlspecialchars($row['category']); ?>

                        </span>

                        <h3>
                            <?php echo htmlspecialchars($row['spot_name']); ?>
                        </h3>

                        <div class="tour-location mb-3">

                            <i class="bi bi-pin-map-fill"></i>

                            <?php echo htmlspecialchars($row['location']); ?>

                        </div>

                        <a
                            href="tourist_spots_details.php?id=<?php echo $row['spot_id']; ?>"
                            class="btn btn-primary rounded-pill w-100">

                            View Details
                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>

            <?php

                }

            } else {

            ?>

            <div class="col-12">

                <div class="text-center py-5">

                    <div class="empty-icon mb-3">

                        <i class="bi bi-geo-alt"></i>

                    </div>

                    <h4 class="fw-bold">
                        No Tourist Spots Available
                    </h4>

                    <p class="text-muted">
                        There are currently no tourist destinations available.
                    </p>

                </div>

            </div>

            <?php

            }

            ?>

        </div>

    </div>

</section>

<?php

include "../includes/public_footer.php";

?>