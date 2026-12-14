<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

$bannerImage = "sual-accommodations-banner.jpg";
$pageTitle = "Nearby Accommodations";
$pageSubtitle = "Find comfortable places to stay while exploring the beautiful destinations of Sual.";

include "../includes/page_banner.php";

?>

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5" data-aos="fade-up">

            <span class="tour-category">
                <i class="bi bi-building"></i>
                Accommodations
            </span>

            <h2 class="fw-bold mt-3">
                Comfortable Places to Stay
            </h2>

            <p class="text-muted mx-auto" style="max-width: 700px;">
                Discover hotels, resorts, inns, lodges, and other comfortable
                places to stay during your visit to Sual.
            </p>

        </div>

        <div class="row g-4">

            <?php

            $query = mysqli_query(
                $conn,
                "
                SELECT *
                FROM accommodations
                WHERE status='Open'
                ORDER BY accommodation_name ASC
                "
            );

            if($query && mysqli_num_rows($query) > 0){

                while($row = mysqli_fetch_assoc($query)){

                    $accommodationId =
                        intval($row['accommodation_id']);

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
                        !empty($row['image'])
                    ){

                        $accommodationImage =
                            $row['image'];

                    }

            ?>

            <div class="col-lg-4 col-md-6" data-aos="fade-up">

                <div class="tour-card">

                    <div class="tour-card-image-wrapper">

                        <?php if($accommodationImage != ""){ ?>

                            <img
                                src="../uploads/<?php echo htmlspecialchars($accommodationImage); ?>"
                                class="tour-card-img"
                                alt="<?php echo htmlspecialchars($row['accommodation_name']); ?>">

                        <?php }else{ ?>

                            <img
                                src="https://placehold.co/600x400?text=No+Image"
                                class="tour-card-img"
                                alt="No image available">

                        <?php } ?>

                    </div>

                    <div class="tour-card-body">

                        <span class="tour-category">

                            <i class="bi bi-building"></i>

                            <?php
                            echo !empty($row['category'])
                                ? htmlspecialchars($row['category'])
                                : "Accommodation";
                            ?>

                        </span>

                        <h3>

                            <?php
                            echo htmlspecialchars(
                                $row['accommodation_name']
                            );
                            ?>

                        </h3>

                        <div class="tour-location mb-3">

                            <i class="bi bi-pin-map-fill"></i>

                            <?php

                            if(!empty($row['barangay'])){

                                echo htmlspecialchars(
                                    $row['barangay']
                                );

                            }elseif(!empty($row['address'])){

                                echo htmlspecialchars(
                                    $row['address']
                                );

                            }else{

                                echo "Sual, Pangasinan";

                            }

                            ?>

                        </div>

                        <a
                            href="accommodation_details.php?id=<?php echo $accommodationId; ?>"
                            class="btn btn-primary rounded-pill w-100">

                            View Details
                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>

            <?php

                }

            }else{

            ?>

            <div class="col-12">

                <div class="text-center py-5">

                    <div class="empty-icon mb-3">

                        <i class="bi bi-building"></i>

                    </div>

                    <h4 class="fw-bold">
                        No Accommodations Available
                    </h4>

                    <p class="text-muted">
                        There are currently no accommodations available.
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