<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
.public-navbar .navbar-brand,
.public-navbar .navbar-brand span,
.public-navbar .navbar-brand strong,
.public-navbar .navbar-brand i {
    color: #ffffff !important;
}

.public-navbar .navbar-brand:hover,
.public-navbar .navbar-brand:hover span,
.public-navbar .navbar-brand:hover strong,
.public-navbar .navbar-brand:hover i {
    color: #ffffff !important;
}
</style>

<nav class="navbar navbar-expand-lg public-navbar">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Sual <strong>Tourism</strong></span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'tourist_spots.php' || $currentPage == 'tourist_spots_details.php') ? 'active' : ''; ?>" href="tourist_spots.php">
                        Tourist Spots
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'activities.php' || $currentPage == 'activity_details.php') ? 'active' : ''; ?>" href="activities.php">
                        Activities
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'accommodation.php' || $currentPage == 'accommodation_details.php') ? 'active' : ''; ?>" href="accommodation.php">
                      Accommodations
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'events.php' || $currentPage == 'event_details.php') ? 'active' : ''; ?>" href="events.php">
                        Events & Announcements
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'gallery.php' || $currentPage == 'gallery_details.php') ? 'active' : ''; ?>" href="gallery.php">
                        Gallery
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>" href="contact.php">
                        Contact Us
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>