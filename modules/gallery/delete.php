<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$gallery_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$query = mysqli_query(
    $conn,
    "
    SELECT title
    FROM gallery
    WHERE gallery_id='$gallery_id'
    "
);

if(!$query || mysqli_num_rows($query) == 0){
    header("Location:index.php");
    exit();
}

$row = mysqli_fetch_assoc($query);

$title = $row['title'];

$images = mysqli_query(
    $conn,
    "
    SELECT image
    FROM gallery_images
    WHERE gallery_id='$gallery_id'
    "
);

if($images){

    while($img = mysqli_fetch_assoc($images)){

        if($img['image'] != ""){

            $imagePath =
                "../../uploads/" . $img['image'];

            if(file_exists($imagePath)){
                unlink($imagePath);
            }

        }

    }

}

mysqli_query(
    $conn,
    "
    DELETE FROM gallery_images
    WHERE gallery_id='$gallery_id'
    "
);

if(mysqli_query(
    $conn,
    "
    DELETE FROM gallery
    WHERE gallery_id='$gallery_id'
    "
)){

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Gallery",
        "Deleted gallery: ".$title
    );

}

header("Location:index.php");
exit();

?>