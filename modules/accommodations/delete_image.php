<?php

include "../../includes/session.php";
include "../../includes/db.php";

if(!isset($_GET['id'])){

    echo "Invalid image.";
    exit();

}

$image_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$query = mysqli_query(
    $conn,
    "
    SELECT accommodation_id, image
    FROM accommodations_images
    WHERE image_id='$image_id'
    "
);

if(mysqli_num_rows($query) == 0){

    echo "Image not found.";
    exit();

}

$row = mysqli_fetch_assoc($query);

$accommodation_id = $row['accommodation_id'];
$image = $row['image'];

$delete = mysqli_query(
    $conn,
    "
    DELETE FROM accommodations_images
    WHERE image_id='$image_id'
    "
);

if($delete){

    if(
        $image != "" &&
        file_exists("../../uploads/".$image)
    ){

        unlink("../../uploads/".$image);

    }

    $remainingQuery = mysqli_query(
        $conn,
        "
        SELECT image
        FROM accommodations_images
        WHERE accommodation_id='$accommodation_id'
        ORDER BY image_id ASC
        LIMIT 1
        "
    );

    if(mysqli_num_rows($remainingQuery) > 0){

        $remaining = mysqli_fetch_assoc(
            $remainingQuery
        );

        $newCover = mysqli_real_escape_string(
            $conn,
            $remaining['image']
        );

        mysqli_query(
            $conn,
            "
            UPDATE accommodations
            SET image='$newCover'
            WHERE accommodation_id='$accommodation_id'
            "
        );

    }else{

        mysqli_query(
            $conn,
            "
            UPDATE accommodations
            SET image=''
            WHERE accommodation_id='$accommodation_id'
            "
        );

    }

    header(
        "Location:edit.php?id=".$accommodation_id
    );

    exit();

}else{

    echo "Error: ".mysqli_error($conn);

}

?>