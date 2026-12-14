<?php

include_once __DIR__ . "/config.php";

?>

<style>
.sidebar-logo img {
    width: 130px !important;
    height: 130px !important;
    object-fit: contain;
    display: block;
    margin: 0 auto 12px !important;
}

.sidebar-logo {
    text-align: center;
    margin-bottom: 25px;
}

@media (max-width: 768px) {
    .sidebar-logo img {
        width: 110px !important;
        height: 110px !important;
    }
}
</style>

<div class="sidebar">

    <div class="sidebar-logo">

        <img
            src="<?php echo BASE_URL; ?>/assets/images/logo-tourism.png"
            alt="Tourism Logo">

        <h2>SUAL TOURISM</h2>

        <p>Information Management System</p>

    </div>

    <hr>

    <ul>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/admin/dashboard.php">

                🏠 Dashboard

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/tourist_spots/index.php">

                📍 Tourist Spots

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/activities/index.php">

                🎯 Activities

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/accommodations/index.php">

                🏨 Accommodations

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/events/index.php">

                📢 Events & Announcements

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/gallery/index.php">

                🖼 Gallery

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/feedback/index.php">

                ⭐ Feedback

            </a>

        </li>

        <?php

        if(
            isset($_SESSION['role']) &&
            $_SESSION['role'] == "Admin"
        ){

        ?>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/users/index.php">

                👤 Users

            </a>

        </li>

        <li>

            <a
                href="<?php echo BASE_URL; ?>/modules/user_logs/index.php">

                📜 User Logs

            </a>

        </li>

        <?php

        }

        ?>

    </ul>

    <hr>

    <div class="logout">

        <a
            href="<?php echo BASE_URL; ?>/admin/logout.php">

            🚪 Logout

        </a>

    </div>

</div>