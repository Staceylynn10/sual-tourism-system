<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(!isset($_GET['id']) || !isset($_GET['spot'])){

    header("Location:index.php");
    exit();

}

$image_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);

$spot_id = mysqli_real_escape_string(
    $conn,
    $_GET['spot']
);




$result = mysqli_query($conn,"
    SELECT image
    FROM tourist_images
    WHERE image_id='$image_id'
    AND spot_id='$spot_id'
");

if(mysqli_num_rows($result) == 0){

    header("Location:edit.php?id=".$spot_id);
    exit();

}

$row = mysqli_fetch_assoc($result);




if(!empty($row['image'])){

    $imagePath =
        "../../uploads/".$row['image'];

    if(file_exists($imagePath)){

        unlink($imagePath);

    }

}




$delete = mysqli_query($conn,"
    DELETE FROM tourist_images
    WHERE image_id='$image_id'
    AND spot_id='$spot_id'
");


if($delete){

  

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Tourist Spots",
        "Deleted gallery image from tourist spot ID: ".$spot_id
    );

}



header(
    "Location:edit.php?id=".$spot_id
);

exit();

?>