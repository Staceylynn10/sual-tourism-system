<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

$bannerImage = "sual-gallery-banner.jpg";
$pageTitle = "Sual Photo Gallery";
$pageSubtitle = "Explore the beauty of Sual through stunning photographs and unforgettable moments.";

include "../includes/page_banner.php";

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string(
        $conn,
        trim($_GET['search'])
    );
}

$category = "";

if(isset($_GET['category'])){
    $category = mysqli_real_escape_string(
        $conn,
        trim($_GET['category'])
    );
}

$query = "
SELECT 
    g.gallery_id,
    g.title,
    g.description,
    g.category,
    COUNT(gi.image_id) AS photo_count,
    MIN(gi.image_id) AS first_image_id
FROM gallery g
LEFT JOIN gallery_images gi
    ON g.gallery_id = gi.gallery_id
WHERE g.status='Open'
";

if($search != ""){
    $query .= "
    AND (
        g.title LIKE '%$search%'
        OR g.category LIKE '%$search%'
    )
    ";
}

if($category != ""){
    $query .= "
    AND g.category='$category'
    ";
}

$query .= "
GROUP BY
    g.gallery_id,
    g.title,
    g.description,
    g.category
ORDER BY g.gallery_id DESC
";

$result = mysqli_query($conn, $query);

?>

<section class="gallery-section">

    <div class="container">

        <div class="gallery-intro text-center" data-aos="fade-up">

            <h2>
                Capture the Beauty of Sual
            </h2>

            <p>
                Browse our collection of scenic landscapes, attractions, festivals, and memorable experiences.
            </p>

        </div>

        <form method="GET" class="mb-4" data-aos="fade-up">

            <div class="row g-2 justify-content-center">

                <div class="col-md-6">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search gallery..."
                        value="<?php echo htmlspecialchars($search); ?>">

                </div>

                <div class="col-md-3">

                    <select
                        name="category"
                        class="form-select">

                        <option value="">
                            All Categories
                        </option>

                        <option value="Tourist Spot"
                        <?php if($category=="Tourist Spot") echo "selected"; ?>>
                            Tourist Spot
                        </option>

                        <option value="Beach"
                        <?php if($category=="Beach") echo "selected"; ?>>
                            Beach
                        </option>

                        <option value="Event"
                        <?php if($category=="Event") echo "selected"; ?>>
                            Event
                        </option>

                        <option value="Festival"
                        <?php if($category=="Festival") echo "selected"; ?>>
                            Festival
                        </option>

                        <option value="Food"
                        <?php if($category=="Food") echo "selected"; ?>>
                            Food
                        </option>

                        <option value="Nature"
                        <?php if($category=="Nature") echo "selected"; ?>>
                            Nature
                        </option>

                        <option value="Others"
                        <?php if($category=="Others") echo "selected"; ?>>
                            Others
                        </option>

                    </select>

                </div>

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-success w-100">

                        Search

                    </button>

                </div>

            </div>

        </form>

        <div class="row g-4">

            <?php

            if($result && mysqli_num_rows($result) > 0){

                while($row = mysqli_fetch_assoc($result)){

                    $image = "";

                    if(!empty($row['first_image_id'])){

                        $imageQuery = mysqli_query(
                            $conn,
                            "
                            SELECT image
                            FROM gallery_images
                            WHERE image_id='{$row['first_image_id']}'
                            LIMIT 1
                            "
                        );

                        if(
                            $imageQuery &&
                            mysqli_num_rows($imageQuery) > 0
                        ){

                            $imageRow =
                                mysqli_fetch_assoc($imageQuery);

                            $image =
                                $imageRow['image'];

                        }

                    }

                    $description =
                        strip_tags(
                            $row['description']
                        );

                    if(strlen($description) > 120){

                        $description =
                            substr(
                                $description,
                                0,
                                120
                            ) . "...";

                    }

            ?>

            <div
                class="col-lg-4 col-md-6"
                data-aos="zoom-in">

                <div class="tour-card">

                    <div class="tour-card-image-wrapper">

                        <?php if(!empty($image)){ ?>

                            <a
                                href="../uploads/<?php echo htmlspecialchars($image); ?>"
                                target="_blank"
                                rel="noopener noreferrer">

                                <img
                                    src="../uploads/<?php echo htmlspecialchars($image); ?>"
                                    class="tour-card-img"
                                    alt="<?php echo htmlspecialchars($row['title']); ?>">

                            </a>

                        <?php }else{ ?>

                            <img
                                src="https://placehold.co/600x400?text=No+Image"
                                class="tour-card-img"
                                alt="No Image Available">

                        <?php } ?>

                    </div>

                    <div class="tour-card-body">

                        <?php if(!empty($row['category'])){ ?>

                            <span class="tour-category">

                                <i class="bi bi-images"></i>

                                <?php echo htmlspecialchars($row['category']); ?>

                            </span>

                        <?php } ?>


                        <h3>

                            <?php echo htmlspecialchars($row['title']); ?>

                        </h3>

                        <div class="tour-location mb-3">

                            <i class="bi bi-camera-fill"></i>

                            <span class="gallery-photo-count">

                                <i class="bi bi-camera"></i>

                                <?php echo $row['photo_count']; ?>

                                <?php
                                echo ($row['photo_count'] == 1)
                                    ? " Photo"
                                    : " Photos";
                                ?>

                            </span>

                        </div>

                        <a
                            href="gallery_details.php?id=<?php echo $row['gallery_id']; ?>"
                            class="btn btn-primary rounded-pill w-100">

                                View Gallery

                        </a>

                    </div>

                </div>

            </div>

            <?php

                }

            }else{

            ?>

            <div class="col-12">

                <div class="no-gallery text-center">

                    <h4>
                        No Gallery Images Available
                    </h4>

                    <p>
                        There are currently no photos available to display.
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