<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(!isset($_GET['id'])){

    header("Location:index.php");
    exit();

}

$feedback_id = mysqli_real_escape_string(
    $conn,
    $_GET['id']
);



$query = mysqli_query($conn,"
    SELECT fname, lname
    FROM feedback
    WHERE feedback_id='$feedback_id'
");

if(mysqli_num_rows($query)==0){

    header("Location:index.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$fullname =
    $row['fname']." ".$row['lname'];




$images = mysqli_query($conn,"
    SELECT image
    FROM feedback_images
    WHERE feedback_id='$feedback_id'
");

while($img = mysqli_fetch_assoc($images)){

    if(
        $img['image'] != "" &&
        file_exists("../../uploads/".$img['image'])
    ){

        unlink("../../uploads/".$img['image']);

    }

}




mysqli_query($conn,"
    DELETE FROM feedback_images
    WHERE feedback_id='$feedback_id'
");




if(mysqli_query($conn,"
    DELETE FROM feedback
    WHERE feedback_id='$feedback_id'
")){

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Feedback",
        "Deleted feedback of ".$fullname
    );

}



header("Location:index.php");
exit();

?>