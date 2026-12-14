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
    SELECT event_id, image
    FROM event_images
    WHERE image_id='$image_id'
    "
);


if(mysqli_num_rows($query) == 0){

    echo "Image not found.";
    exit();

}


$row = mysqli_fetch_assoc($query);

$event_id = $row['event_id'];
$image = $row['image'];


$delete = mysqli_query(
    $conn,
    "
    DELETE FROM event_images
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
        FROM event_images
        WHERE event_id='$event_id'
        ORDER BY image_id ASC
        LIMIT 1
        "
    );


    if(mysqli_num_rows($remainingQuery) > 0){

        $remaining = mysqli_fetch_assoc($remainingQuery);

        $newCover = mysqli_real_escape_string(
            $conn,
            $remaining['image']
        );


        mysqli_query(
            $conn,
            "
            UPDATE events
            SET image='$newCover'
            WHERE event_id='$event_id'
            "
        );

    }else{

        mysqli_query(
            $conn,
            "
            UPDATE events
            SET image=''
            WHERE event_id='$event_id'
            "
        );

    }


    echo "success";

}else{

    echo "Error: ".mysqli_error($conn);

}

?>