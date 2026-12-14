<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['update'])){

    $event_id = mysqli_real_escape_string($conn, $_POST['event_id'] ?? '');

    $content_type = isset($_POST['content_type']) && $_POST['content_type'] === 'Announcement'
        ? 'Announcement'
        : 'Event';

    $event_name = mysqli_real_escape_string($conn, trim($_POST['event_name'] ?? ''));
    $category = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
    $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $venue = mysqli_real_escape_string($conn, trim($_POST['venue'] ?? ''));
    $barangay = mysqli_real_escape_string($conn, trim($_POST['barangay'] ?? ''));
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date'] ?? '');
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time'] ?? '');
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time'] ?? '');
    $status = mysqli_real_escape_string($conn, trim($_POST['status'] ?? ''));

    $eventQuery = mysqli_query(
        $conn,
        "SELECT image FROM events WHERE event_id='$event_id'"
    );

    if(!$eventQuery || mysqli_num_rows($eventQuery) == 0){
        header("Location:index.php");
        exit();
    }

    if($content_type === 'Event'){

        if($event_date === '' || $start_time === '' || $end_time === '' || $venue === '' || $barangay === ''){
            echo "Error: Please complete all required event information.";
            exit();
        }

        if($end_time <= $start_time){
            echo "<script>alert('End time must be later than start time.'); history.back();</script>";
            exit();
        }

        if(!in_array($status, ['Upcoming','Ongoing','Finished'], true)){
            $status = 'Upcoming';
        }

    }else{

        $event_date = '';
        $start_time = '';
        $end_time = '';
        $venue = '';
        $barangay = '';

        if(!in_array($status, ['Published','Hidden'], true)){
            $status = 'Published';
        }

    }

    if($event_name === '' || $description === '' || $category === ''){
        echo "Error: Please complete the required information.";
        exit();
    }

    $imagesQuery = mysqli_query(
        $conn,
        "SELECT image FROM event_images WHERE event_id='$event_id' ORDER BY image_id ASC"
    );

    $existingImages = [];

    while($imageRow = mysqli_fetch_assoc($imagesQuery)){
        $existingImages[] = $imageRow['image'];
    }

    $newImageIndexes = [];

    if(isset($_FILES['images']['name'])){

        foreach($_FILES['images']['name'] as $key => $name){

            if($_FILES['images']['error'][$key] == 0 && trim($name) !== ''){

                $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                if(in_array($extension, ['jpg','jpeg','png','webp'], true)){
                    $newImageIndexes[] = $key;
                }
            }
        }
    }

    $totalImages = count($existingImages) + count($newImageIndexes);
    $minimumImages = $content_type === 'Event' ? 2 : 1;

    if($totalImages < $minimumImages){
        echo "Error: Please keep at least " . $minimumImages . " image" . ($minimumImages > 1 ? "s" : "") . ".";
        exit();
    }

    $update = "
    UPDATE events SET
        content_type='$content_type',
        event_name='$event_name',
        category='$category',
        description='$description',
        venue='$venue',
        barangay='$barangay',
        event_date='$event_date',
        start_time='$start_time',
        end_time='$end_time',
        status='$status'
    WHERE event_id='$event_id'
    ";

    if(!mysqli_query($conn, $update)){
        echo "Error: " . mysqli_error($conn);
        exit();
    }

    foreach($newImageIndexes as $key){

        $safeName = preg_replace(
            "/[^A-Za-z0-9._-]/",
            "_",
            basename($_FILES['images']['name'][$key])
        );

        $imageName = time() . "_" . $key . "_" . $safeName;
        $destination = "../../uploads/" . $imageName;

        if(move_uploaded_file($_FILES['images']['tmp_name'][$key], $destination)){

            $imageNameEscaped = mysqli_real_escape_string($conn, $imageName);

            mysqli_query(
                $conn,
                "INSERT INTO event_images (event_id, image) VALUES ('$event_id', '$imageNameEscaped')"
            );
        }
    }

    $coverQuery = mysqli_query(
        $conn,
        "SELECT image FROM event_images WHERE event_id='$event_id' ORDER BY image_id ASC LIMIT 1"
    );

    if($coverQuery && mysqli_num_rows($coverQuery) > 0){
        $coverRow = mysqli_fetch_assoc($coverQuery);
        $coverImage = mysqli_real_escape_string($conn, $coverRow['image']);
        mysqli_query($conn, "UPDATE events SET image='$coverImage' WHERE event_id='$event_id'");
    }else{
        mysqli_query($conn, "UPDATE events SET image='' WHERE event_id='$event_id'");
    }

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Events and Announcements",
        "Updated $content_type: $event_name"
    );

    header("Location:index.php?success=updated");
    exit();
}

?>
