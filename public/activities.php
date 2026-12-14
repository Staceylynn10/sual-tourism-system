<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

$bannerImage = "sual-activities-banner.jpg";
$pageTitle = "Exciting Activities";
$pageSubtitle = "Experience fun and adventure while exploring the beautiful municipality of Sual.";

include "../includes/page_banner.php";

$spot_id = isset($_GET['spot_id']) ? intval($_GET['spot_id']) : 0;

$spotName = "";

if($spot_id > 0){

    $spotQuery = mysqli_query(
        $conn,
        "
        SELECT spot_name
        FROM tourist_spots
        WHERE spot_id='$spot_id'
        LIMIT 1
        "
    );

    if($spotQuery && mysqli_num_rows($spotQuery) > 0){

        $spotData = mysqli_fetch_assoc($spotQuery);
        $spotName = $spotData['spot_name'];

    }

}

?>

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5" data-aos="fade-up">

            <span class="tour-category">

                <i class="bi bi-bicycle"></i>

                Activities

            </span>

            <?php if(!empty($spotName)){ ?>

                <h2 class="fw-bold mt-3">

                    Activities at
                    <?php echo htmlspecialchars($spotName); ?>

                </h2>

                <p class="text-muted mx-auto" style="max-width:700px;">

                    Discover exciting activities and experiences available
                    at this tourist destination.

                </p>

            <?php }else{ ?>

                <h2 class="fw-bold mt-3">

                    Experience Adventure

                </h2>

                <p class="text-muted mx-auto" style="max-width:700px;">

                    Discover exciting outdoor activities and unforgettable
                    experiences waiting for you in Sual.

                </p>

            <?php } ?>

        </div>

        <div class="row g-4">

            <?php

            if($spot_id > 0){

                $query = mysqli_query(
                    $conn,
                    "
                    SELECT *
                    FROM activities
                    WHERE spot_id='$spot_id'
                    AND status='Open'
                    ORDER BY activity_name ASC
                    "
                );

            }else{

                $query = mysqli_query(
                    $conn,
                    "
                    SELECT *
                    FROM activities
                    WHERE status='Open'
                    ORDER BY activity_name ASC
                    "
                );

            }

            if($query && mysqli_num_rows($query) > 0){

                while($row = mysqli_fetch_assoc($query)){

                    $activityId =
                        intval($row['activity_id']);

                    $imageQuery = mysqli_query(
                        $conn,
                        "
                        SELECT image
                        FROM activity_images
                        WHERE activity_id='$activityId'
                        ORDER BY image_id ASC
                        LIMIT 1
                        "
                    );

                    $activityImage = "";

                    if(
                        $imageQuery &&
                        mysqli_num_rows($imageQuery) > 0
                    ){

                        $imageRow =
                            mysqli_fetch_assoc($imageQuery);

                        if(!empty($imageRow['image'])){

                            $activityImage =
                                $imageRow['image'];

                        }

                    }

                    if(
                        $activityImage == "" &&
                        !empty($row['image'])
                    ){

                        $activityImage =
                            $row['image'];

                    }

            ?>

           <div class="col-lg-4 col-md-6" data-aos="fade-up">

                <div class="tour-card">

                    <div class="tour-card-image-wrapper">

                        <?php if($activityImage != ""){ ?>

                            <img
                                src="../uploads/<?php echo htmlspecialchars($activityImage); ?>"
                                class="tour-card-img"
                                alt="<?php echo htmlspecialchars($row['activity_name']); ?>">

                        <?php }else{ ?>

                            <img
                                src="https://placehold.co/600x400?text=No+Image"
                                class="tour-card-img"
                                alt="No image available">

                        <?php } ?>

                    </div>

                    <div class="tour-card-body">

                        <span class="tour-category">

                            <i class="bi bi-bicycle"></i>

                            <?php

                            if(!empty($row['category'])){

                                echo htmlspecialchars(
                                    $row['category']
                                );

                            }else{

                                echo "Activity";

                            }

                            ?>

                        </span>

                        <h3>

                            <?php

                            echo htmlspecialchars(
                                $row['activity_name']
                            );

                            ?>

                        </h3>

                        <?php if(!empty($row['duration'])){ ?>

                        <div class="tour-location mb-3">

                            <i class="bi bi-clock-fill"></i>

                            <?php echo htmlspecialchars(
                                $row['duration']
                            ); ?>

                        </div>

                        <?php } ?>

                        <a
                            href="activity_details.php?id=<?php echo $activityId; ?>"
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

                        <i class="bi bi-bicycle"></i>

                    </div>

                    <h4 class="fw-bold">

                        No Activities Available

                    </h4>

                    <p class="text-muted">

                        <?php if(!empty($spotName)){ ?>

                            There are currently no activities available for

                            <?php echo htmlspecialchars($spotName); ?>.

                        <?php }else{ ?>

                            There are currently no activities available to display.

                        <?php } ?>

                    </p>

                </div>

            </div>

            <?php

            }

            ?>

        </div>

        <?php if($spot_id > 0){ ?>

        <div class="text-center mt-5">

            <a
                href="tourist_spots_details.php?id=<?php echo $spot_id; ?>"
                class="btn btn-outline-primary rounded-pill px-4">

                <i class="bi bi-arrow-left"></i>

                Back to
                <?php echo htmlspecialchars($spotName); ?>

            </a>

        </div>

        <?php } ?>

    </div>

</section>

<?php

include "../includes/public_footer.php";

?>