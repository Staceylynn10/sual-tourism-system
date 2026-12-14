<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['save'])){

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

    if(!isset($_FILES['images']) || !isset($_FILES['images']['name'])){
        echo "Error: Please select an image.";
        exit();
    }

    $allowed = ['jpg','jpeg','png','webp'];
    $validImages = [];

    foreach($_FILES['images']['name'] as $key => $name){

        if($_FILES['images']['error'][$key] == 0 && trim($name) !== ''){

            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if(in_array($extension, $allowed, true)){
                $validImages[] = $key;
            }

        }

    }

    $minimumImages = $content_type === 'Event' ? 2 : 1;

    if(count($validImages) < $minimumImages){
        echo "Error: Please select at least " . $minimumImages . " image" . ($minimumImages > 1 ? "s" : "") . ".";
        exit();
    }

    $insert = "
    INSERT INTO events
    (
        content_type,
        event_name,
        category,
        description,
        venue,
        barangay,
        event_date,
        start_time,
        end_time,
        image,
        status
    )
    VALUES
    (
        '$content_type',
        '$event_name',
        '$category',
        '$description',
        '$venue',
        '$barangay',
        '$event_date',
        '$start_time',
        '$end_time',
        '',
        '$status'
    )
    ";

    if(!mysqli_query($conn, $insert)){
        echo "Error: " . mysqli_error($conn);
        exit();
    }

    $event_id = mysqli_insert_id($conn);
    $firstImage = '';

    foreach($validImages as $key){

        $safeName = preg_replace(
            "/[^A-Za-z0-9._-]/",
            "_",
            basename($_FILES['images']['name'][$key])
        );

        $imageName = time() . "_" . $key . "_" . $safeName;
        $destination = "../../uploads/" . $imageName;

        if(move_uploaded_file($_FILES['images']['tmp_name'][$key], $destination)){

            if($firstImage === ''){
                $firstImage = $imageName;
            }

            $imageNameEscaped = mysqli_real_escape_string($conn, $imageName);

            mysqli_query(
                $conn,
                "INSERT INTO event_images (event_id, image) VALUES ('$event_id', '$imageNameEscaped')"
            );
        }
    }

    if($firstImage === ''){
        mysqli_query($conn, "DELETE FROM events WHERE event_id='$event_id'");
        echo "Error: Images could not be uploaded.";
        exit();
    }

    $firstImageEscaped = mysqli_real_escape_string($conn, $firstImage);

    mysqli_query(
        $conn,
        "UPDATE events SET image='$firstImageEscaped' WHERE event_id='$event_id'"
    );

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Events and Announcements",
        "Added $content_type: $event_name"
    );

    header("Location:index.php?success=added");
    exit();
}

?>
