<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(!isset($_GET['id']) || !isset($_GET['gallery'])){
    header("Location: index.php");
    exit();
}

$image_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$gallery_id = mysqli_real_escape_string(
    $conn,
    $_GET['gallery']
);

$query = mysqli_query(
    $conn,
    "
    SELECT image
    FROM gallery_images
    WHERE image_id='$image_id'
    AND gallery_id='$gallery_id'
    "
);

if(!$query || mysqli_num_rows($query) == 0){
    header("Location: edit.php?id=".$gallery_id);
    exit();
}

$row = mysqli_fetch_assoc($query);

$image = $row['image'];

if($image != ""){

    $imagePath = "../../uploads/".$image;

    if(file_exists($imagePath)){
        unlink($imagePath);
    }

}

if(mysqli_query(
    $conn,
    "
    DELETE FROM gallery_images
    WHERE image_id='$image_id'
    AND gallery_id='$gallery_id'
    "
)){

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Gallery",
        "Deleted gallery image ID: ".$image_id
    );

}

header("Location: edit.php?id=".$gallery_id);
exit();

?>