<?php

include "../../includes/session.php";
include "../../includes/db.php";

if(isset($_POST['save'])){

    $spot_id = isset($_POST['spot_id'])
        ? trim($_POST['spot_id'])
        : "";

    $activity_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['activity_name'])
    );

    $description = mysqli_real_escape_string(
        $conn,
        trim($_POST['description'])
    );

    $durationInput = trim($_POST['duration'] ?? '');

    if($durationInput === '' || !ctype_digit($durationInput) || (int)$durationInput < 1){
        echo "<script>alert('Duration must be a whole number greater than 0.'); history.back();</script>";
        exit();
    }

    $duration = mysqli_real_escape_string(
        $conn,
        $durationInput
    );

    $price = mysqli_real_escape_string(
        $conn,
        trim($_POST['price'])
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    if($spot_id == ""){

        $spot_id_sql = "NULL";

    }else{

        $spot_id_sql = "'" . mysqli_real_escape_string(
            $conn,
            $spot_id
        ) . "'";

    }

    if(
        !isset($_FILES['images']) ||
        !isset($_FILES['images']['name'])
    ){

        die("Please select at least 2 images.");

    }

    $validFiles = [];

    foreach($_FILES['images']['name'] as $i => $name){

        if(
            $name != "" &&
            $_FILES['images']['error'][$i] == 0
        ){

            $validFiles[] = $i;

        }

    }

    $totalFiles = count($validFiles);

    if($totalFiles < 2){

        die("Please select at least 2 images.");

    }

    $query = "
    INSERT INTO activities
    (
        spot_id,
        activity_name,
        description,
        duration,
        price,
        image,
        status
    )
    VALUES
    (
        $spot_id_sql,
        '$activity_name',
        '$description',
        '$duration',
        '$price',
        '',
        '$status'
    )";

    if(mysqli_query($conn,$query)){

        $activity_id = mysqli_insert_id($conn);

        $allowed = [
            'jpg',
            'jpeg',
            'png',
            'gif',
            'webp'
        ];

        $cover_image = "";

        foreach($validFiles as $index => $i){

            $extension = strtolower(
                pathinfo(
                    $_FILES['images']['name'][$i],
                    PATHINFO_EXTENSION
                )
            );

            if(!in_array($extension,$allowed)){
                continue;
            }

            $originalName = basename(
                $_FILES['images']['name'][$i]
            );

            $safeName = preg_replace(
                "/[^A-Za-z0-9._-]/",
                "_",
                $originalName
            );

            $filename =
                time()
                . "_"
                . $index
                . "_"
                . $safeName;

            $uploadPath =
                "../../uploads/".$filename;

            if(move_uploaded_file(
                $_FILES['images']['tmp_name'][$i],
                $uploadPath
            )){

                if($cover_image == ""){

                    $cover_image = $filename;

                }

                mysqli_query(
                    $conn,
                    "
                    INSERT INTO activity_images
                    (
                        activity_id,
                        image
                    )
                    VALUES
                    (
                        '$activity_id',
                        '$filename'
                    )
                    "
                );

            }

        }

        if($cover_image == ""){

            mysqli_query(
                $conn,
                "
                DELETE FROM activities
                WHERE activity_id='$activity_id'
                "
            );

            die("No valid images were uploaded.");

        }

        mysqli_query(
            $conn,
            "
            UPDATE activities
            SET image='$cover_image'
            WHERE activity_id='$activity_id'
            "
        );

        if(isset($_SESSION['admin_id'])){

            mysqli_query(
                $conn,
                "
                INSERT INTO user_logs
                (
                    admin_id,
                    module,
                    action
                )
                VALUES
                (
                    '".$_SESSION['admin_id']."',
                    'Activities',
                    'Added activity: ".$activity_name."'
                )
                "
            );

        }

        header("Location:index.php?success=added");
        exit();

    }else{

        echo "Error: ".mysqli_error($conn);

    }

}

?>