<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

date_default_timezone_set("Asia/Manila");

$bannerImage = "sual-events-banner.jpg";
$pageTitle = "Upcoming Events and Announcements";
$pageSubtitle = "Celebrate, explore, and experience the exciting festivals and community events happening in Sual.";

include "../includes/page_banner.php";

?>

<section class="events-section">

    <div class="events-wrapper">

        <div class="events-intro text-center" data-aos="fade-up">

            <h2>
                Exciting Events and Announcements Await
            </h2>

            <p>
                Join festivals, cultural celebrations, sports activities,
                and community gatherings in Sual.
            </p>

        </div>

        <div class="row g-4">

            <?php

            $query = mysqli_query(
                $conn,
                "SELECT *
                 FROM events
                 WHERE status IN ('Upcoming', 'Ongoing')
                 ORDER BY event_date ASC"
            );

            if ($query && mysqli_num_rows($query) > 0) {

                while ($row = mysqli_fetch_assoc($query)) {

            ?>

            <div class="col-lg-4 col-md-6" data-aos="fade-up">

                <div class="tour-card">

                    <div class="tour-card-image-wrapper">

                        <?php if (!empty($row['image'])) { ?>

                            <img
                                src="../uploads/<?php echo htmlspecialchars($row['image']); ?>"
                                class="tour-card-img"
                                alt="<?php echo htmlspecialchars($row['event_name']); ?>">

                        <?php } else { ?>

                            <img
                                src="https://placehold.co/600x400?text=No+Image"
                                class="tour-card-img"
                                alt="No Image Available">

                        <?php } ?>

                    </div>

                    <div class="tour-card-body">

                        <span class="tour-category">

                            <i class="bi bi-calendar-event-fill"></i>

                            <?php

                            echo !empty($row['category'])
                                ? htmlspecialchars($row['category'])
                                : "Event";

                            ?>

                        </span>


                        <h3>

                            <?php
                            echo htmlspecialchars($row['event_name']);
                            ?>

                        </h3>

                        <div class="event-info">

                            <strong>
                                <i class="bi bi-calendar3"></i>
                                Date:
                            </strong>

                            <?php

                            if (!empty($row['event_date'])) {

                                echo date(
                                    "F d, Y",
                                    strtotime($row['event_date'])
                                );

                            } else {

                                echo "Date not available";

                            }

                            ?>

                        </div>

                        <div class="event-info">

                            <strong>
                                <i class="bi bi-geo-alt-fill"></i>
                                Venue:
                            </strong>

                            <?php

                            echo !empty($row['venue'])
                                ? htmlspecialchars($row['venue'])
                                : "Venue not available";

                            ?>

                        </div>

                        <div class="event-info">

                            <strong>
                                <i class="bi bi-info-circle-fill"></i>
                                Status:
                            </strong>

                            <?php if ($row['status'] === "Upcoming") { ?>

                                <span class="badge bg-warning text-dark">
                                    Upcoming
                                </span>

                            <?php } elseif ($row['status'] === "Ongoing") { ?>

                                <span class="badge bg-success">
                                    Ongoing
                                </span>

                            <?php } ?>

                        </div>

                        <a
                            href="event_details.php?id=<?php echo intval($row['event_id']); ?>"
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

                <div class="no-events">

                    <h4>
                        No Upcoming Events and Announcements Available
                    </h4>

                    <p>
                        There are currently no upcoming or ongoing events to display.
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