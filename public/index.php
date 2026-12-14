
<?php
include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

$featured = [];

$spotQuery = "
    SELECT
        ts.spot_id,
        ts.spot_name,
        ts.category,
        ts.location,
        COALESCE(fr.review_count, 0) AS review_count,
        COALESCE(fr.average_rating, 0) AS average_rating,
        CASE
            WHEN COALESCE(fr.review_count, 0) > 0 THEN
                (
                    (COALESCE(fr.review_count, 0) / (COALESCE(fr.review_count, 0) + 3.0))
                    * COALESCE(fr.average_rating, 0)
                )
                +
                (
                    (3.0 / (COALESCE(fr.review_count, 0) + 3.0))
                    * 3.0
                )
            ELSE 0
        END AS ranking_score
    FROM tourist_spots ts
    LEFT JOIN (
        SELECT
            item_id,
            COUNT(*) AS review_count,
            AVG(rating) AS average_rating
        FROM feedback
        WHERE item_type = 'Tourist Spot'
        AND status = 'Approved'
        GROUP BY item_id
    ) fr ON fr.item_id = ts.spot_id
    ORDER BY
        CASE
            WHEN COALESCE(fr.review_count, 0) > 0 THEN 1
            ELSE 0
        END DESC,
        ranking_score DESC,
        review_count DESC,
        ts.spot_id DESC
    LIMIT 4
";

$spotResult = mysqli_query($conn, $spotQuery);

if ($spotResult) {
    while ($spot = mysqli_fetch_assoc($spotResult)) {
        $spot['image'] = '';

        $spotId = (int) $spot['spot_id'];

        $imgQuery = "
            SELECT image
            FROM tourist_images
            WHERE spot_id = $spotId
            ORDER BY image_id ASC
            LIMIT 1
        ";

        $imgResult = mysqli_query($conn, $imgQuery);

        if ($imgResult && ($img = mysqli_fetch_assoc($imgResult))) {
            $spot['image'] = $img['image'];
        }

        $featured[] = $spot;
    }
}

$fallbackImages = [
    'images/sual-tourist-spots.jpg',
    'images/hero.jpg',
    'images/sual-accommodations.jpg',
    'images/sual-gallery.jpg'
];
?>

<style>
:root {
    --coral: #f4515b;
    --coral-dark: #cf303b;
    --navy: #182b3a;
    --muted: #66717c;
    --soft: #fff7f7;
}

.public-navbar {
    background: linear-gradient(90deg, #a91f27, #c62832) !important;
    padding: 15px 0 !important;
    box-shadow: 0 5px 18px rgba(87, 20, 25, 0.18) !important;
}

.public-navbar .navbar-brand {
    font-size: 25px !important;
    font-weight: 800 !important;
}

.public-navbar .navbar-brand i {
    font-size: 27px !important;
}

.public-navbar .navbar-nav {
    gap: 9px !important;
}

.public-navbar .nav-link {
    padding: 9px 15px !important;
    border-radius: 24px;
    font-weight: 600 !important;
    transition: 0.2s ease;
}

.public-navbar .nav-link:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, 0.12);
}

.public-navbar .nav-link.active {
    background: var(--coral) !important;
    color: #fff !important;
}


.home-modern-hero {
    position: relative;
    min-height: 540px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(
            90deg,
            rgba(5, 19, 29, 0.78),
            rgba(5, 19, 29, 0.40) 55%,
            rgba(5, 19, 29, 0.08)
        ),
        url('images/hero.jpg') center center / cover no-repeat;
}

.home-modern-hero::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 90px;
    background: linear-gradient(to bottom, transparent, #fff);
    pointer-events: none;
}

.home-modern-content {
    position: relative;
    z-index: 2;
    max-width: 760px;
    padding: 80px 0 110px;
    color: #fff;
}

.home-modern-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 30px;
    background: rgba(244, 81, 91, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.28);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.home-modern-title {
    margin: 18px 0 15px;
    font-size: clamp(58px, 7vw, 92px);
    line-height: 0.92;
    font-weight: 900;
    letter-spacing: -4px;
    color: #fff;
}

.home-modern-title span {
    color: #ff6670;
    font-family: cursive;
    font-style: italic;
    font-weight: 700;
    letter-spacing: -2px;
}

.home-modern-text {
    max-width: 610px;
    margin-bottom: 28px;
    font-size: 16px;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.93);
}

.home-modern-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.home-modern-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 21px;
    border-radius: 30px;
    text-decoration: none !important;
    font-size: 13px;
    font-weight: 800;
    transition: 0.2s ease;
}

.home-modern-btn:hover {
    transform: translateY(-2px);
}

.home-modern-btn.primary {
    background: var(--coral);
    color: #fff !important;
    box-shadow: 0 9px 20px rgba(0, 0, 0, 0.2);
}

.home-modern-btn.secondary {
    border: 1px solid rgba(255, 255, 255, 0.65);
    background: rgba(0, 0, 0, 0.18);
    color: #fff !important;
    backdrop-filter: blur(5px);
}

.home-featured {
    padding: 65px 0 55px;
    background: #fff;
}

.home-section-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 26px;
}

.home-kicker {
    display: block;
    margin-bottom: 5px;
    color: var(--coral);
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 1.8px;
    text-transform: uppercase;
}

.home-section-head h2 {
    margin: 0;
    color: var(--navy);
    font-size: 31px;
    font-weight: 900;
}

.home-section-head p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 13px;
}

.home-viewall {
    padding-bottom: 5px;
    border-bottom: 2px solid #ffd2d5;
    color: var(--coral) !important;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none !important;
    white-space: nowrap;
}

.home-spot-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.home-spot-card {
    overflow: hidden;
    border: 1px solid #eee;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 7px 24px rgba(22, 38, 51, 0.07);
    transition: 0.25s ease;
}

.home-spot-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 32px rgba(22, 38, 51, 0.12);
}

.home-spot-image {
    position: relative;
    height: 195px;
    overflow: hidden;
    background: #eee;
}

.home-spot-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s ease;
}

.home-spot-card:hover .home-spot-image img {
    transform: scale(1.06);
}

.home-spot-tag {
    position: absolute;
    top: 13px;
    left: 13px;
    padding: 6px 11px;
    border-radius: 20px;
    background: #ffdce0;
    color: var(--coral);
    font-size: 10px;
    font-weight: 800;
}

.home-heart {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.28);
    color: #fff;
}

.home-spot-body {
    padding: 15px 16px 17px;
}

.home-spot-body h3 {
    margin: 0 0 6px;
    overflow: hidden;
    color: var(--navy);
    font-size: 16px;
    font-weight: 900;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.home-spot-location {
    margin-bottom: 12px;
    overflow: hidden;
    color: #7a838c;
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.home-spot-location i {
    color: var(--coral);
}

.home-spot-rating {
    margin-bottom: 11px;
    color: #d83c47;
    font-size: 14px;
    font-weight: 700;
}

.home-spot-rating span {
    font-size: 17px;
}

.home-spot-rating small {
    margin-left: 3px;
    color: #7a7a7a;
    font-size: 11px;
    font-weight: 500;
}

.home-spot-no-rating {
    color: #888;
    font-size: 12px;
    font-weight: 500;
}

.home-details {
    color: var(--coral) !important;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none !important;
}

.home-details:hover {
    color: var(--coral-dark) !important;
}


.home-benefits {
    padding: 20px 0 60px;
    background: #fff;
}

.home-benefit-wrap {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    padding: 20px;
    border: 1px solid #f7e5e6;
    border-radius: 20px;
    background: #fffafa;
}

.home-benefit {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 20px;
    border-right: 1px solid #f0dfe1;
}

.home-benefit:last-child {
    border-right: 0;
}

.home-benefit-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #ffdfe2;
    color: var(--coral);
    font-size: 18px;
}

.home-benefit h4 {
    margin: 0 0 2px;
    color: var(--navy);
    font-size: 12px;
    font-weight: 800;
}

.home-benefit p {
    margin: 0;
    color: #7b838a;
    font-size: 10px;
}


.home-explore {
    padding: 65px 0;
    background: #fff8f8;
}

.home-explore-grid {
    display: grid;
    grid-template-columns: 1.25fr 0.75fr;
    gap: 20px;
}

.home-explore-card {
    position: relative;
    min-height: 300px;
    overflow: hidden;
    border-radius: 22px;
    color: #fff;
    text-decoration: none !important;
}

.home-explore-card img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s ease;
}

.home-explore-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.75),
        transparent 65%
    );
}

.home-explore-card:hover img {
    transform: scale(1.05);
}

.home-explore-content {
    position: absolute;
    z-index: 2;
    right: 25px;
    bottom: 23px;
    left: 25px;
}

.home-explore-content small {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.home-explore-content h3 {
    margin: 6px 0;
    font-size: 27px;
    font-weight: 900;
}

.home-explore-content p {
    margin: 0;
    color: rgba(255, 255, 255, 0.88);
    font-size: 12px;
}


.home-final {
    padding: 75px 0;
    background: linear-gradient(135deg, #b52029, #df4650);
    color: #fff;
    text-align: center;
}

.home-final h2 {
    margin-bottom: 10px;
    font-size: 38px;
    font-weight: 900;
}

.home-final p {
    max-width: 650px;
    margin: 0 auto 24px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 14px;
}

.home-final .home-modern-btn.secondary {
    background: #fff;
    border-color: #fff;
    color: var(--coral) !important;
}


@media (max-width: 992px) {
    .home-spot-grid,
    .home-benefit-wrap {
        grid-template-columns: repeat(2, 1fr);
    }

    .home-benefit:nth-child(2) {
        border-right: 0;
    }

    .home-explore-grid {
        grid-template-columns: 1fr;
    }

    .home-modern-title {
        font-size: 70px;
    }
}

@media (max-width: 768px) {
    .home-section-head {
        align-items: flex-start;
        flex-direction: column;
    }

    .home-spot-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .home-benefit {
        border-right: 0;
    }

    .home-modern-content {
        padding: 65px 0 100px;
    }

    .home-modern-title {
        font-size: 60px;
    }

    .public-navbar .navbar-nav {
        gap: 2px !important;
    }

    .public-navbar .nav-link {
        padding: 8px 11px !important;
    }
}

@media (max-width: 560px) {
    .home-spot-grid,
    .home-benefit-wrap {
        grid-template-columns: 1fr;
    }

    .home-modern-title {
        font-size: 52px;
        letter-spacing: -2px;
    }

    .home-modern-text {
        font-size: 14px;
    }

    .home-benefit {
        border-bottom: 1px solid #f0dfe1;
    }

    .home-benefit:last-child {
        border-bottom: 0;
    }

    .home-explore-card {
        min-height: 260px;
    }

    .home-final h2 {
        font-size: 30px;
    }
}
</style>

<section class="home-modern-hero">
    <div class="container">
        <div class="home-modern-content" data-aos="fade-up">
            <div class="home-modern-badge">
                <i class="bi bi-geo-alt-fill"></i>
                WELCOME TO SUAL, PANGASINAN
            </div>

            <h1 class="home-modern-title">
                Discover <span>Sual</span>
            </h1>

            <p class="home-modern-text">
                Explore beautiful destinations, meaningful experiences,
                local culture, and the coastal charm of Sual, Pangasinan.
                Your next destination starts here.
            </p>

            <div class="home-modern-actions">
                <a class="home-modern-btn primary" href="tourist_spots.php">
                    <i class="bi bi-compass-fill"></i>
                    Explore Tourist Spots
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a class="home-modern-btn secondary" href="activities.php">
                    <i class="bi bi-map"></i>
                    Discover Activities
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="home-featured">
    <div class="container">
        <div class="home-section-head">
            <div>
                <span class="home-kicker">Featured Destinations</span>
                <h2>Top Tourist Spots</h2>
                <p>
                    Discover the most visited and loved spots in Sual, Pangasinan.
                </p>
            </div>

            <a class="home-viewall" href="tourist_spots.php">
                View All Spots
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="home-spot-grid">
            <?php if (!empty($featured)): ?>
                <?php foreach ($featured as $i => $spot): ?>

                    <?php
                    $spotName = htmlspecialchars($spot['spot_name']);
                    $category = htmlspecialchars($spot['category']);
                    $location = htmlspecialchars($spot['location']);

                    if (!empty($spot['image'])) {
                        $src = '../uploads/' . rawurlencode($spot['image']);
                    } else {
                        $src = $fallbackImages[$i % count($fallbackImages)];
                    }
                    ?>

                    <article
                        class="home-spot-card"
                        data-aos="fade-up"
                        data-aos-delay="<?php echo $i * 70; ?>"
                    >
                        <div class="home-spot-image">
                            <img
                                src="<?php echo htmlspecialchars($src); ?>"
                                alt="<?php echo $spotName; ?>"
                                onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallbackImages[$i % count($fallbackImages)]); ?>';"
                            >

                            <span class="home-spot-tag">
                                <i class="bi bi-tree-fill"></i>
                                <?php echo $category; ?>
                            </span>

                            <span class="home-heart">
                                <i class="bi bi-heart"></i>
                            </span>
                        </div>

                        <div class="home-spot-body">
                            <h3 title="<?php echo $spotName; ?>">
                                <?php echo $spotName; ?>
                            </h3>

                            <div
                                class="home-spot-location"
                                title="<?php echo $location; ?>"
                            >
                                <i class="bi bi-geo-alt-fill"></i>
                                <?php echo $location; ?>
                            </div>

                            <?php if ((int) $spot['review_count'] > 0): ?>
                                <div class="home-spot-rating">
                                    <span>★</span>
                                    <?php echo number_format((float) $spot['average_rating'], 1); ?>

                                    <small>
                                        (<?php echo (int) $spot['review_count']; ?>
                                        <?php echo ((int) $spot['review_count'] === 1) ? 'review' : 'reviews'; ?>)
                                    </small>
                                </div>
                            <?php else: ?>
                                <div class="home-spot-rating home-spot-no-rating">
                                    No reviews yet
                                </div>
                            <?php endif; ?>

                            <a
                                class="home-details"
                                href="tourist_spots_details.php?id=<?php echo (int) $spot['spot_id']; ?>"
                            >
                                View Details
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>

                <?php endforeach; ?>
            <?php else: ?>

                <div style="grid-column: 1 / -1; text-align:center; padding:40px 20px;">
                    <i
                        class="bi bi-geo-alt"
                        style="font-size:40px;color:#f4515b;"
                    ></i>

                    <h3 style="margin-top:12px;color:#182b3a;">
                        No Tourist Spots Available
                    </h3>

                    <p style="color:#777;">
                        Tourist destinations will appear here once they are added.
                    </p>
                </div>

            <?php endif; ?>
        </div>
    </div>
</section>

<section class="home-benefits">
    <div class="container">
        <div class="home-benefit-wrap">

            <div class="home-benefit">
                <div class="home-benefit-icon">
                    <i class="bi bi-camera-fill"></i>
                </div>

                <div>
                    <h4>Beautiful Scenery</h4>
                    <p>Capture unforgettable moments</p>
                </div>
            </div>

            <div class="home-benefit">
                <div class="home-benefit-icon">
                    <i class="bi bi-compass-fill"></i>
                </div>

                <div>
                    <h4>Local Culture</h4>
                    <p>Experience the true Sual</p>
                </div>
            </div>

            <div class="home-benefit">
                <div class="home-benefit-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div>
                    <h4>Friendly Community</h4>
                    <p>Warm people, warm welcome</p>
                </div>
            </div>

            <div class="home-benefit">
                <div class="home-benefit-icon">
                    <i class="bi bi-leaf-fill"></i>
                </div>

                <div>
                    <h4>Clean &amp; Safe</h4>
                    <p>A place you can trust</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="home-explore">
    <div class="container">

        <div class="home-section-head">
            <div>
                <span class="home-kicker">More to Explore</span>
                <h2>Plan Your Sual Experience</h2>
                <p>
                    Find activities, places to stay, events, and more.
                </p>
            </div>
        </div>

        <div class="home-explore-grid">

            <a class="home-explore-card" href="activities.php">
                <img
                    src="images/sual-activities.jpg"
                    alt="Activities in Sual"
                >

                <div class="home-explore-content">
                    <small>EXPERIENCES</small>
                    <h3>Discover Activities</h3>
                    <p>
                        Find things to do and experiences to enjoy in Sual.
                    </p>
                </div>
            </a>

            <a class="home-explore-card" href="accommodation.php">
                <img
                    src="images/sual-accommodations.jpg"
                    alt="Accommodations in Sual"
                >

                <div class="home-explore-content">
                    <small>STAY</small>
                    <h3>Find Accommodations</h3>
                    <p>
                        Choose a place to stay during your visit.
                    </p>
                </div>
            </a>

        </div>
    </div>
</section>

<section class="home-final">
    <div class="container">

        <h2>Ready to Discover Sual?</h2>

        <p>
            Start exploring the destinations, activities, accommodations,
            events, and experiences waiting for you in Sual, Pangasinan.
        </p>

        <div class="home-modern-actions justify-content-center">

            <a
                class="home-modern-btn secondary"
                href="tourist_spots.php"
            >
                <i class="bi bi-compass-fill"></i>
                Start Exploring
            </a>

            <a
                class="home-modern-btn secondary"
                href="contact.php"
            >
                <i class="bi bi-envelope-fill"></i>
                Contact Us
            </a>

        </div>
    </div>
</section>

<?php include "../includes/public_footer.php"; ?>
