<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(!isset($_GET['id'])){

    header("Location:index.php");
    exit();

}

$id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$get = mysqli_query(
    $conn,
    "
    SELECT accommodation_name
    FROM accommodations
    WHERE accommodation_id='$id'
    "
);

if(!$get){

    die("Error: ".mysqli_error($conn));

}

if(mysqli_num_rows($get) == 0){

    header("Location:index.php");
    exit();

}

$data = mysqli_fetch_assoc($get);

$accommodation_name =
    $data['accommodation_name'];

$images = mysqli_query(
    $conn,
    "
    SELECT image
    FROM accommodations_images
    WHERE accommodation_id='$id'
    "
);

if(!$images){

    die("Error: ".mysqli_error($conn));

}

while($img = mysqli_fetch_assoc($images)){

    if(
        !empty($img['image']) &&
        file_exists(
            "../../uploads/".$img['image']
        )
    ){

        unlink(
            "../../uploads/".$img['image']
        );

    }

}

$deleteImages = mysqli_query(
    $conn,
    "
    DELETE FROM accommodations_images
    WHERE accommodation_id='$id'
    "
);

if(!$deleteImages){

    die(
        "Error deleting accommodation images: "
        .mysqli_error($conn)
    );

}

$deleteAccommodation = mysqli_query(
    $conn,
    "
    DELETE FROM accommodations
    WHERE accommodation_id='$id'
    "
);

if(!$deleteAccommodation){

    die(
        "Error deleting accommodation: "
        .mysqli_error($conn)
    );

}

addLog(
    $conn,
    $_SESSION['admin_id'],
    "Nearby Accommodation",
    "Deleted accommodation: ".$accommodation_name
);

header(
    "Location:index.php?success=deleted"
);

exit();

?>