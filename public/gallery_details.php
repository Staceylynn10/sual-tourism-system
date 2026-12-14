<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

if(!isset($_GET['id'])){

    header("Location: gallery.php");
    exit();

}

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "
    SELECT *
    FROM gallery
    WHERE gallery_id='$id'
    AND status='Open'
    "
);

if(!$query || mysqli_num_rows($query)==0){

    header("Location: gallery.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$images = mysqli_query(
    $conn,
    "
    SELECT image
    FROM gallery_images
    WHERE gallery_id='$id'
    ORDER BY image_id ASC
    "
);

?>

<section class="gallery-details-section">

<div class="container">

    <a
        href="gallery.php"
        class="gallery-back-button">

        <i class="bi bi-arrow-left"></i>
        <span>Back to Gallery</span>

    </a>

    <div class="gallery-details-card">

        <div class="gallery-header">

            <span class="gallery-details-category">

                <i class="bi bi-images"></i>

                <?php echo htmlspecialchars($row['category']); ?>

            </span>

            <h1 class="gallery-details-title">

                <?php echo htmlspecialchars($row['title']); ?>

            </h1>

            <p class="gallery-photo-total">

                <i class="bi bi-camera"></i>

                <?php

                $imageCount = 0;

                if($images){

                    $imageCount = mysqli_num_rows($images);

                }

                echo $imageCount;

                echo $imageCount == 1
                    ? " Photo"
                    : " Photos";

                ?>

            </p>

        </div>

        <div class="gallery-photo-grid">

            <?php

            if(
                $images &&
                mysqli_num_rows($images) > 0
            ){

                while(
                    $imageRow =
                    mysqli_fetch_assoc($images)
                ){

            ?>

                <div class="gallery-photo-item">

                    <a
                        href="../uploads/<?php echo htmlspecialchars($imageRow['image']); ?>"
                        target="_blank"
                        rel="noopener noreferrer">

                        <img
                            src="../uploads/<?php echo htmlspecialchars($imageRow['image']); ?>"
                            alt="<?php echo htmlspecialchars($row['title']); ?>">

                    </a>

                </div>

            <?php

                }

            }else{

            ?>

                <div class="no-gallery">

                    <h4>
                        No Photos Available
                    </h4>

                    <p>
                        This gallery does not have any uploaded photos yet.
                    </p>

                </div>

            <?php

            }

            ?>

        </div>

        <div class="gallery-description-section">

            <h3>
                About This Gallery
            </h3>

            <p>

                <?php

                echo nl2br(
                    htmlspecialchars(
                        $row['description']
                    )
                );

                ?>

            </p>

        </div>

    </div>

</div>

</section>


<?php include "../includes/public_footer.php";

?>