<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(!isset($_GET['id'])){

    header("Location:index.php");
    exit();

}

$spot_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);




$query = mysqli_query($conn,"
    SELECT spot_name, image
    FROM tourist_spots
    WHERE spot_id='$spot_id'
");

if(mysqli_num_rows($query) == 0){

    header("Location:index.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$spot_name = $row['spot_name'];
$main_image = $row['image'];



if(
    $main_image != "" &&
    file_exists("../../uploads/".$main_image)
){

    unlink("../../uploads/".$main_image);

}



$gallery = mysqli_query($conn,"
    SELECT image
    FROM tourist_images
    WHERE spot_id='$spot_id'
");



while($img = mysqli_fetch_assoc($gallery)){

    if(
        $img['image'] != "" &&
        file_exists("../../uploads/".$img['image'])
    ){

        unlink("../../uploads/".$img['image']);

    }

}



mysqli_query($conn,"
    DELETE FROM tourist_images
    WHERE spot_id='$spot_id'
");

$delete = mysqli_query($conn,"
    DELETE FROM tourist_spots
    WHERE spot_id='$spot_id'
");



if($delete){

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Tourist Spots",
        "Deleted tourist spot: ".$spot_name
    );

}




header("Location:index.php?success=deleted");
exit();

?>