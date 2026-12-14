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



$get = mysqli_query($conn,"
    SELECT *
    FROM activities
    WHERE activity_id='$id'
");

if(mysqli_num_rows($get)==0){

    header("Location:index.php");
    exit();

}

$row = mysqli_fetch_assoc($get);

$activity_name = $row['activity_name'];
$spot_id = $row['spot_id'];
$cover_image = $row['image'];




$images = mysqli_query($conn,"
    SELECT image
    FROM activity_images
    WHERE activity_id='$id'
");

while($img = mysqli_fetch_assoc($images)){

    if(
        $img['image'] != "" &&
        file_exists("../../uploads/".$img['image'])
    ){

        unlink(
            "../../uploads/".$img['image']
        );

    }

}



if(
    $cover_image != "" &&
    file_exists("../../uploads/".$cover_image)
){

    unlink(
        "../../uploads/".$cover_image
    );

}


mysqli_query($conn,"
    DELETE FROM activity_images
    WHERE activity_id='$id'
");


$delete = "
    DELETE FROM activities
    WHERE activity_id='$id'
";


if(mysqli_query($conn,$delete)){



    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Activities",
        "Deleted activity: ".$activity_name
    );


   
    header(
        "Location:index.php?spot_id=".$spot_id."&success=deleted"
    );

    exit();


}else{

    echo "Error: ".mysqli_error($conn);

}

?>