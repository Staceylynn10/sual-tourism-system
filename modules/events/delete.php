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


$query = mysqli_query($conn,"
SELECT event_name, image, content_type
FROM events
WHERE event_id='$id'
");

if(mysqli_num_rows($query) == 0){

    header("Location:index.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$event_name = $row['event_name'];
$image = $row['image'];
$content_type = !empty($row['content_type']) ? $row['content_type'] : 'Event';


if(
    $image != "" &&
    file_exists("../../uploads/".$image)
){

    unlink(
        "../../uploads/".$image
    );

}




if(mysqli_query($conn,"
DELETE FROM events
WHERE event_id='$id'
")){


    

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Events and Announcements",
        "Deleted ".$content_type.": ".$event_name
    );

}



header(
    "Location:index.php?success=deleted"
);

exit();

?>