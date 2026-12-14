<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['update'])){

    $accommodation_id = mysqli_real_escape_string(
        $conn,
        $_POST['accommodation_id']
    );

    $spot_id = isset($_POST['spot_id'])
        ? trim($_POST['spot_id'])
        : "";

    $accommodation_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['accommodation_name'])
    );

    $category = mysqli_real_escape_string(
        $conn,
        trim($_POST['category'])
    );

    $description = mysqli_real_escape_string(
        $conn,
        trim($_POST['description'])
    );

    $address = mysqli_real_escape_string(
        $conn,
        trim($_POST['address'])
    );

    $barangay = mysqli_real_escape_string(
        $conn,
        trim($_POST['barangay'])
    );

    $contactInput = trim($_POST['contact'] ?? "");

    if($contactInput !== "" && !preg_match('/^09[0-9]{9}$/', $contactInput)){
        echo "<script>alert('Contact number must be exactly 11 digits and start with 09.'); history.back();</script>";
        exit();
    }

    $contact = mysqli_real_escape_string(
        $conn,
        $contactInput
    );

    $contact_person = mysqli_real_escape_string(
        $conn,
        trim($_POST['contact_person'])
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'])
    );

    $operating_hours = mysqli_real_escape_string(
        $conn,
        trim($_POST['operating_hours'])
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    $latitude = isset($_POST['latitude'])
        ? trim($_POST['latitude'])
        : "";

    $longitude = isset($_POST['longitude'])
        ? trim($_POST['longitude'])
        : "";

    $google_map = isset($_POST['google_map'])
        ? trim($_POST['google_map'])
        : "";

    $amenities = isset($_POST['amenities'])
        ? trim($_POST['amenities'])
        : "";

    $amenities = mysqli_real_escape_string(
        $conn,
        $amenities
    );

    if($spot_id == ""){

        $spot_id_sql = "NULL";

    }else{

        $spot_id_sql = "'" . mysqli_real_escape_string(
            $conn,
            $spot_id
        ) . "'";

    }

    if($latitude == "" || !is_numeric($latitude)){

        $latitude_sql = "NULL";

    }else{

        $latitude_sql = "'" . mysqli_real_escape_string(
            $conn,
            $latitude
        ) . "'";

    }

    if($longitude == "" || !is_numeric($longitude)){

        $longitude_sql = "NULL";

    }else{

        $longitude_sql = "'" . mysqli_real_escape_string(
            $conn,
            $longitude
        ) . "'";

    }

    if($google_map == ""){

        $google_map_sql = "NULL";

    }else{

        $google_map_sql = "'" . mysqli_real_escape_string(
            $conn,
            $google_map
        ) . "'";

    }

    $existingQuery = mysqli_query(
        $conn,
        "
        SELECT COUNT(*) AS total
        FROM accommodations_images
        WHERE accommodation_id='$accommodation_id'
        "
    );

    if(!$existingQuery){

        die("Error: ".mysqli_error($conn));

    }

    $existingRow = mysqli_fetch_assoc(
        $existingQuery
    );

    $existingImageCount =
        (int)$existingRow['total'];

    $validFiles = [];

    if(
        isset($_FILES['images']) &&
        isset($_FILES['images']['name'])
    ){

        foreach(
            $_FILES['images']['name']
            as $key => $name
        ){

            if(
                $name != "" &&
                $_FILES['images']['error'][$key] == 0
            ){

                $validFiles[] = $key;

            }

        }

    }

    $newImageCount =
        count($validFiles);

    $totalImageCount =
        $existingImageCount +
        $newImageCount;

    if($totalImageCount < 2){

        if($existingImageCount == 0){

            die(
                "This accommodation needs at least 2 images. Please select at least 2 images."
            );

        }

        die(
            "This accommodation needs at least "
            .(2 - $existingImageCount)
            ." more image."
        );

    }

    $update = "
    UPDATE accommodations SET

        spot_id=$spot_id_sql,

        accommodation_name='$accommodation_name',

        category='$category',

        description='$description',

        address='$address',

        barangay='$barangay',

        contact='$contact',

        contact_person='$contact_person',

        email='$email',

        operating_hours='$operating_hours',

        amenities='$amenities',

        status='$status',

        latitude=$latitude_sql,

        longitude=$longitude_sql,

        google_map=$google_map_sql

    WHERE accommodation_id='$accommodation_id'
    ";

    if(!mysqli_query($conn,$update)){

        echo "Error: ".mysqli_error($conn);
        exit();

    }

    if($newImageCount > 0){

        $allowed = [
            'jpg',
            'jpeg',
            'png',
            'gif',
            'webp'
        ];

        $coverImageQuery = mysqli_query(
            $conn,
            "
            SELECT image
            FROM accommodations
            WHERE accommodation_id='$accommodation_id'
            "
        );

        if(!$coverImageQuery){

            echo "Error: ".mysqli_error($conn);
            exit();

        }

        $coverImageRow =
            mysqli_fetch_assoc(
                $coverImageQuery
            );

        $cover_image =
            isset($coverImageRow['image'])
            ? $coverImageRow['image']
            : "";

        foreach(
            $validFiles
            as $key
        ){

            $extension = strtolower(
                pathinfo(
                    $_FILES['images']['name'][$key],
                    PATHINFO_EXTENSION
                )
            );

            if(!in_array($extension,$allowed)){

                continue;

            }

            $originalName =
                basename(
                    $_FILES['images']['name'][$key]
                );

            $safeName =
                preg_replace(
                    "/[^A-Za-z0-9._-]/",
                    "_",
                    $originalName
                );

            $filename =
                time()
                ."_"
                .$key
                ."_"
                .$safeName;

            $uploadPath =
                "../../uploads/".$filename;

            if(
                move_uploaded_file(
                    $_FILES['images']['tmp_name'][$key],
                    $uploadPath
                )
            ){

                $imageInsert = mysqli_query(
                    $conn,
                    "
                    INSERT INTO accommodations_images
                    (
                        accommodation_id,
                        image
                    )
                    VALUES
                    (
                        '$accommodation_id',
                        '$filename'
                    )
                    "
                );

                if(!$imageInsert){

                    echo "Error: ".mysqli_error($conn);
                    exit();

                }

                if($cover_image == ""){

                    $cover_image =
                        $filename;

                }

            }

        }

        if($cover_image != ""){

            mysqli_query(
                $conn,
                "
                UPDATE accommodations
                SET image='$cover_image'
                WHERE accommodation_id='$accommodation_id'
                "
            );

        }

    }

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Nearby Accommodation",
        "Updated accommodation: ".$accommodation_name
    );

    header(
        "Location:index.php?success=updated"
    );

    exit();

}

?>