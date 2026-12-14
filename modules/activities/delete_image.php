<?php

include "../../includes/session.php";
include "../../includes/db.php";

if(!isset($_GET['id']) || !isset($_GET['activity'])){

    header("Location:index.php");
    exit();

}

$image_id = intval($_GET['id']);
$activity_id = intval($_GET['activity']);




$result = mysqli_query($conn,"
    SELECT image
    FROM activity_images
    WHERE image_id='$image_id'
    AND activity_id='$activity_id'
");


if(mysqli_num_rows($result) == 0){

    header("Location:edit.php?id=".$activity_id);
    exit();

}


$row = mysqli_fetch_assoc($result);



if(
    $row['image'] != "" &&
    file_exists("../../uploads/".$row['image'])
){

    unlink(
        "../../uploads/".$row['image']
    );

}




mysqli_query($conn,"
    DELETE FROM activity_images
    WHERE image_id='$image_id'
    AND activity_id='$activity_id'
");




$activity = mysqli_query($conn,"
    SELECT image
    FROM activities
    WHERE activity_id='$activity_id'
");

if(mysqli_num_rows($activity) > 0){

    $activityRow = mysqli_fetch_assoc($activity);

    if($activityRow['image'] == $row['image']){

   

        $remaining = mysqli_query($conn,"
            SELECT image
            FROM activity_images
            WHERE activity_id='$activity_id'
            ORDER BY image_id ASC
            LIMIT 1
        ");

        if(mysqli_num_rows($remaining) > 0){

            $newCover = mysqli_fetch_assoc($remaining);

            mysqli_query($conn,"
                UPDATE activities
                SET image='".$newCover['image']."'
                WHERE activity_id='$activity_id'
            ");

        }else{

            mysqli_query($conn,"
                UPDATE activities
                SET image=''
                WHERE activity_id='$activity_id'
            ");

        }

    }

}




header(
    "Location:edit.php?id=".$activity_id
);

exit();

?>