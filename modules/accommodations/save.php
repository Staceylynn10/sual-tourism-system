<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['save'])){

    $spot_id = isset($_POST['spot_id'])
        ? trim($_POST['spot_id'])
        : "";

    $accommodation_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['accommodation_name'] ?? "")
    );

    $category = mysqli_real_escape_string(
        $conn,
        trim($_POST['category'] ?? "")
    );

    $description = mysqli_real_escape_string(
        $conn,
        trim($_POST['description'] ?? "")
    );

    $address = mysqli_real_escape_string(
        $conn,
        trim($_POST['address'] ?? "")
    );

    $barangay = mysqli_real_escape_string(
        $conn,
        trim($_POST['barangay'] ?? "")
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
        trim($_POST['contact_person'] ?? "")
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'] ?? "")
    );

    $operating_hours = mysqli_real_escape_string(
        $conn,
        trim($_POST['operating_hours'] ?? "")
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status'] ?? "Open"
    );

    $amenities = isset($_POST['amenities'])
        ? trim($_POST['amenities'])
        : "";

    if($amenities != ""){

        $amenityArray = json_decode(
            $amenities,
            true
        );

        if(is_array($amenityArray)){

            $cleanAmenities = [];

            foreach($amenityArray as $amenity){

                $amenity = trim($amenity);

                if($amenity != ""){

                    $cleanAmenities[] = $amenity;

                }

            }

            $amenities = json_encode(
                $cleanAmenities,
                JSON_UNESCAPED_UNICODE
            );

        }else{

            $amenities = "";

        }

    }

    $amenities = mysqli_real_escape_string(
        $conn,
        $amenities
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

    if($spot_id == ""){

        $spot_id_sql = "NULL";

    }else{

        $spot_id_sql = "'" . mysqli_real_escape_string(
            $conn,
            $spot_id
        ) . "'";

    }

    $latitude_sql = "NULL";
    $longitude_sql = "NULL";
    $google_map_sql = "NULL";

    if($latitude != "" && is_numeric($latitude)){

        $latitude_sql = "'" . mysqli_real_escape_string(
            $conn,
            $latitude
        ) . "'";

    }

    if($longitude != "" && is_numeric($longitude)){

        $longitude_sql = "'" . mysqli_real_escape_string(
            $conn,
            $longitude
        ) . "'";

    }

    if($google_map != ""){

        $google_map_sql = "'" . mysqli_real_escape_string(
            $conn,
            $google_map
        ) . "'";

    }

    if($accommodation_name == ""){

        die("Accommodation name is required.");

    }

    $validFiles = [];

    if(
        isset($_FILES['images']) &&
        isset($_FILES['images']['name']) &&
        is_array($_FILES['images']['name'])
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

    if(count($validFiles) < 2){

        die(
            "This accommodation needs at least 2 images. Please select at least 2 images."
        );

    }

    $query = "
    INSERT INTO accommodations
    (
        spot_id,
        accommodation_name,
        category,
        description,
        address,
        barangay,
        contact,
        contact_person,
        email,
        operating_hours,
        amenities,
        status,
        latitude,
        longitude,
        google_map
    )
    VALUES
    (
        $spot_id_sql,
        '$accommodation_name',
        '$category',
        '$description',
        '$address',
        '$barangay',
        '$contact',
        '$contact_person',
        '$email',
        '$operating_hours',
        '$amenities',
        '$status',
        $latitude_sql,
        $longitude_sql,
        $google_map_sql
    )
    ";

    if(!mysqli_query($conn, $query)){

        echo "Error: " . mysqli_error($conn);
        exit();

    }

    $accommodation_id = mysqli_insert_id($conn);

    $cover_image = "";

    $allowed = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp'
    ];

    foreach($validFiles as $key){

        $extension = strtolower(
            pathinfo(
                $_FILES['images']['name'][$key],
                PATHINFO_EXTENSION
            )
        );

        if(!in_array($extension, $allowed)){

            continue;

        }

        $originalName = basename(
            $_FILES['images']['name'][$key]
        );

        $safeName = preg_replace(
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
            "../../uploads/" . $filename;

        if(
            move_uploaded_file(
                $_FILES['images']['tmp_name'][$key],
                $uploadPath
            )
        ){

            $imageQuery = "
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
            ";

            if(!mysqli_query($conn, $imageQuery)){

                echo "Error saving image: " . mysqli_error($conn);
                exit();

            }

            if($cover_image == ""){

                $cover_image = $filename;

            }

        }

    }

    if($cover_image != ""){

        $coverQuery = "
        UPDATE accommodations
        SET image='$cover_image'
        WHERE accommodation_id='$accommodation_id'
        ";

        if(!mysqli_query($conn, $coverQuery)){

            echo "Error updating cover image: " . mysqli_error($conn);
            exit();

        }

    }

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Nearby Accommodation",
        "Added accommodation: " . $accommodation_name
    );

    header(
        "Location:index.php?success=added"
    );

    exit();

}

?>