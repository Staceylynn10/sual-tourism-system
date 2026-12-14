<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if (!isset($_POST['update'])) {
    header("Location:index.php");
    exit();
}

$spot_id = mysqli_real_escape_string(
    $conn,
    $_POST['spot_id']
);

$spot_name = mysqli_real_escape_string(
    $conn,
    trim($_POST['spot_name'])
);

$category = mysqli_real_escape_string(
    $conn,
    trim($_POST['category'])
);

$description = mysqli_real_escape_string(
    $conn,
    trim($_POST['description'])
);

$location = mysqli_real_escape_string(
    $conn,
    trim($_POST['location'])
);

$contactInput = trim($_POST['contact'] ?? '');

if($contactInput !== '' && !preg_match('/^09[0-9]{9}$/', $contactInput)){
    echo "<script>alert('Contact number must be exactly 11 digits and start with 09.'); history.back();</script>";
    exit();
}

$contact = mysqli_real_escape_string(
    $conn,
    $contactInput
);

$opening_hours = mysqli_real_escape_string(
    $conn,
    trim($_POST['opening_hours'])
);

$entrance_type = isset($_POST['entrance_type'])
    ? trim($_POST['entrance_type'])
    : "";

$entrance_fee = isset($_POST['entrance_fee'])
    ? trim($_POST['entrance_fee'])
    : "";

if ($entrance_type === "Free Entrance") {

    $entrance_fee = "Free Entrance";

} elseif ($entrance_type === "Paid") {

    if ($entrance_fee === "") {

        echo "<script>
        alert('Please enter the entrance fee amount.');
        history.back();
        </script>";

        exit();

    }

} else {

    echo "<script>
    alert('Please select an entrance fee type.');
    history.back();
    </script>";

    exit();

}

$entrance_fee = mysqli_real_escape_string(
    $conn,
    $entrance_fee
);

$latitude = mysqli_real_escape_string(
    $conn,
    trim($_POST['latitude'])
);

$longitude = mysqli_real_escape_string(
    $conn,
    trim($_POST['longitude'])
);

$google_map = mysqli_real_escape_string(
    $conn,
    trim($_POST['google_map'])
);

$status = mysqli_real_escape_string(
    $conn,
    trim($_POST['status'])
);

if (!in_array($status, ["Open", "Closed"])) {

    echo "<script>
    alert('Invalid status.');
    history.back();
    </script>";

    exit();

}

$query = mysqli_query(
    $conn,
    "
    SELECT image
    FROM tourist_spots
    WHERE spot_id='$spot_id'
    "
);

if (!$query || mysqli_num_rows($query) == 0) {

    header("Location:index.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$oldImage = $row['image'];
$image = $oldImage;

$allowed = [
    'jpg',
    'jpeg',
    'png',
    'gif',
    'webp'
];

$existingGalleryQuery = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tourist_images
    WHERE spot_id='$spot_id'
    "
);

$existingGalleryRow =
mysqli_fetch_assoc($existingGalleryQuery);

$existingGalleryCount =
(int)$existingGalleryRow['total'];

$newGalleryCount = 0;

if (
    isset($_FILES['gallery_images']) &&
    isset($_FILES['gallery_images']['name'])
) {

    $totalFiles =
    count($_FILES['gallery_images']['name']);

    for (
        $i = 0;
        $i < $totalFiles;
        $i++
    ) {

        if (
            $_FILES['gallery_images']['error'][$i] != 0
        ) {
            continue;
        }

        $extension = strtolower(
            pathinfo(
                $_FILES['gallery_images']['name'][$i],
                PATHINFO_EXTENSION
            )
        );

        if (in_array($extension, $allowed)) {
            $newGalleryCount++;
        }

    }

}

$totalGalleryImages =
$existingGalleryCount + $newGalleryCount;

if ($totalGalleryImages < 2) {

    echo "<script>
    alert('You need at least 2 gallery images. Current total after this update: "
    . $totalGalleryImages .
    ".');
    history.back();
    </script>";

    exit();

}

if (
    isset($_FILES['image']) &&
    isset($_FILES['image']['error']) &&
    $_FILES['image']['error'] == 0
) {

    $extension = strtolower(
        pathinfo(
            $_FILES['image']['name'],
            PATHINFO_EXTENSION
        )
    );

    if (in_array($extension, $allowed)) {

        $originalName =
        basename($_FILES['image']['name']);

        $safeName =
        preg_replace(
            "/[^A-Za-z0-9._-]/",
            "_",
            $originalName
        );

        $newImage =
        time()
        . "_main_"
        . uniqid()
        . "_"
        . $safeName;

        $target =
        "../../uploads/" . $newImage;

        if (
            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $target
            )
        ) {

            $image = $newImage;

        }

    }

}

$update = "
UPDATE tourist_spots SET

spot_name='$spot_name',

category='$category',

description='$description',

location='$location',

contact='$contact',

opening_hours='$opening_hours',

entrance_fee='$entrance_fee',

latitude='$latitude',

longitude='$longitude',

google_map='$google_map',

image='$image',

status='$status'

WHERE spot_id='$spot_id'
";

if (mysqli_query($conn, $update)) {

    if (
        isset($_FILES['gallery_images']) &&
        isset($_FILES['gallery_images']['name'])
    ) {

        $total =
        count($_FILES['gallery_images']['name']);

        for (
            $i = 0;
            $i < $total;
            $i++
        ) {

            if (
                $_FILES['gallery_images']['error'][$i] != 0
            ) {
                continue;
            }

            $extension = strtolower(
                pathinfo(
                    $_FILES['gallery_images']['name'][$i],
                    PATHINFO_EXTENSION
                )
            );

            if (!in_array($extension, $allowed)) {
                continue;
            }

            $originalName =
            basename(
                $_FILES['gallery_images']['name'][$i]
            );

            $safeName =
            preg_replace(
                "/[^A-Za-z0-9._-]/",
                "_",
                $originalName
            );

            $filename =
            time()
            . "_gallery_"
            . uniqid()
            . "_"
            . $i
            . "_"
            . $safeName;

            $target =
            "../../uploads/" . $filename;

            if (
                move_uploaded_file(
                    $_FILES['gallery_images']['tmp_name'][$i],
                    $target
                )
            ) {

                $filenameSafe =
                mysqli_real_escape_string(
                    $conn,
                    $filename
                );

                mysqli_query(
                    $conn,
                    "
                    INSERT INTO tourist_images
                    (
                        spot_id,
                        image
                    )
                    VALUES
                    (
                        '$spot_id',
                        '$filenameSafe'
                    )
                    "
                );

            }

        }

    }

    if (
        $oldImage != "" &&
        $image != $oldImage
    ) {

        $oldImageSafe =
        mysqli_real_escape_string(
            $conn,
            $oldImage
        );

        $imageCheck = mysqli_query(
            $conn,
            "
            SELECT image_id
            FROM tourist_images
            WHERE spot_id='$spot_id'
            AND image='$oldImageSafe'
            LIMIT 1
            "
        );

        if (
            (!$imageCheck ||
            mysqli_num_rows($imageCheck) == 0) &&
            file_exists("../../uploads/" . $oldImage)
        ) {

            unlink(
                "../../uploads/" . $oldImage
            );

        }

    }

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Tourist Spots",
        "Updated tourist spot: " . $spot_name
    );

    header(
        "Location:index.php?success=updated"
    );

    exit();

} else {

    echo "Error: " . mysqli_error($conn);

}

?>