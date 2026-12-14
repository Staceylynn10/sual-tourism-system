<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['save'])){

    $spot_name = mysqli_real_escape_string($conn, $_POST['spot_name'] ?? '');
    $category = mysqli_real_escape_string($conn, $_POST['category'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $location = mysqli_real_escape_string($conn, $_POST['barangay'] ?? '');
    $contactInput = trim($_POST['contact'] ?? '');

    if($contactInput !== '' && !preg_match('/^09[0-9]{9}$/', $contactInput)){
        echo "<script>alert('Contact number must be exactly 11 digits and start with 09.'); history.back();</script>";
        exit();
    }

    $contact = mysqli_real_escape_string($conn, $contactInput);
    $opening_hours = mysqli_real_escape_string($conn, $_POST['opening_hours'] ?? '');
    $entrance_fee = mysqli_real_escape_string($conn, $_POST['entrance_fee'] ?? '');

    $latitude = mysqli_real_escape_string($conn, $_POST['latitude'] ?? '');
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude'] ?? '');
    $google_map = mysqli_real_escape_string($conn, $_POST['google_map'] ?? '');

    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Open');

    $image = "";

    $query = "
    INSERT INTO tourist_spots
    (
        spot_name,
        category,
        description,
        location,
        contact,
        opening_hours,
        entrance_fee,
        latitude,
        longitude,
        google_map,
        image,
        status
    )
    VALUES
    (
        '$spot_name',
        '$category',
        '$description',
        '$location',
        '$contact',
        '$opening_hours',
        '$entrance_fee',
        '$latitude',
        '$longitude',
        '$google_map',
        '$image',
        '$status'
    )
    ";

    if(mysqli_query($conn, $query)){

        $spot_id = mysqli_insert_id($conn);

        addLog(
            $conn,
            $_SESSION['admin_id'],
            "Tourist Spots",
            "Added tourist spot: ".$spot_name
        );

        if(isset($_FILES['images']) && !empty($_FILES['images']['name'][0])){

            $count = count($_FILES['images']['name']);

            for($i = 0; $i < $count; $i++){

                if($_FILES['images']['error'][$i] == 0){

                    $originalName = basename($_FILES['images']['name'][$i]);

                    $extension = pathinfo($originalName, PATHINFO_EXTENSION);

                    $baseName = pathinfo($originalName, PATHINFO_FILENAME);

                    $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $baseName);

                    $filename = time() . "_" . $i . "_" . $safeName . "." . $extension;

                    $target = "../../uploads/" . $filename;

                    if(move_uploaded_file(
                        $_FILES['images']['tmp_name'][$i],
                        $target
                    )){

                        if($i == 0){

                            $image = mysqli_real_escape_string($conn, $filename);

                            mysqli_query($conn, "
                                UPDATE tourist_spots
                                SET image='$image'
                                WHERE spot_id='$spot_id'
                            ");

                        }

                        $safeFilename = mysqli_real_escape_string($conn, $filename);

                        mysqli_query($conn, "
                            INSERT INTO tourist_images
                            (
                                spot_id,
                                image
                            )
                            VALUES
                            (
                                '$spot_id',
                                '$safeFilename'
                            )
                        ");

                    }

                }

            }

        }

        header("Location:index.php?success=added");
        exit();

    }else{

        echo "Error: " . mysqli_error($conn);

    }

}

?>