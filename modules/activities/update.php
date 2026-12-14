<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['update'])){

    $activity_id = mysqli_real_escape_string(
        $conn,
        $_POST['activity_id']
    );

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

    $update = "
    UPDATE activities SET
        spot_id=$spot_id_sql,
        activity_name='$activity_name',
        description='$description',
        duration='$duration',
        price='$price',
        status='$status'
    WHERE activity_id='$activity_id'
    ";

    if(!mysqli_query($conn,$update)){

        echo "Error: ".mysqli_error($conn);
        exit();

    }

    $existingQuery = mysqli_query(
        $conn,
        "
        SELECT COUNT(*) AS total
        FROM activity_images
        WHERE activity_id='$activity_id'
        "
    );

    $existingRow =
        mysqli_fetch_assoc($existingQuery);

    $existingImageCount =
        (int)$existingRow['total'];

    $validFiles = [];

    if(
        isset($_FILES['images']) &&
        isset($_FILES['images']['name'])
    ){

        foreach(
            $_FILES['images']['name']
            as $i => $name
        ){

            if(
                $name != "" &&
                $_FILES['images']['error'][$i] == 0
            ){

                $validFiles[] = $i;

            }

        }

    }

    $newImageCount =
        count($validFiles);

    $totalImageCount =
        $existingImageCount + $newImageCount;

    if($totalImageCount < 2){

        if($existingImageCount == 0){

            die(
                "This activity needs at least 2 images. Please select at least 2 images."
            );

        }

        die(
            "This activity needs at least 2 images. Please add at least "
            .(2 - $existingImageCount)
            ." more image."
        );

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
            FROM activities
            WHERE activity_id='$activity_id'
            "
        );

        $coverImageRow =
            mysqli_fetch_assoc($coverImageQuery);

        $cover_image =
            isset($coverImageRow['image'])
            ? $coverImageRow['image']
            : "";

        foreach(
            $validFiles
            as $index => $i
        ){

            $extension = strtolower(
                pathinfo(
                    $_FILES['images']['name'][$i],
                    PATHINFO_EXTENSION
                )
            );

            if(!in_array($extension,$allowed)){

                continue;

            }

            $originalName =
                basename(
                    $_FILES['images']['name'][$i]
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
                .$index
                ."_"
                .$safeName;

            $uploadPath =
                "../../uploads/".$filename;

            if(
                move_uploaded_file(
                    $_FILES['images']['tmp_name'][$i],
                    $uploadPath
                )
            ){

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
                UPDATE activities
                SET image='$cover_image'
                WHERE activity_id='$activity_id'
                "
            );

        }

    }

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Activities",
        "Updated activity: ".$activity_name
    );

    if($spot_id == ""){

        header(
            "Location:index.php?success=updated"
        );

    }else{

        header(
            "Location:index.php?spot_id=".$spot_id."&success=updated"
        );

    }

    exit();

}

?>