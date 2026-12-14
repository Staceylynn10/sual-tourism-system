<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['update'])){

    $gallery_id = mysqli_real_escape_string(
        $conn,
        $_POST['gallery_id']
    );

    $title = mysqli_real_escape_string(
        $conn,
        trim($_POST['title'] ?? '')
    );

    $description = mysqli_real_escape_string(
        $conn,
        trim($_POST['description'] ?? '')
    );

    $category = mysqli_real_escape_string(
        $conn,
        trim($_POST['category'] ?? '')
    );

    $status = mysqli_real_escape_string(
        $conn,
        trim($_POST['status'] ?? 'Open')
    );

    $checkQuery = "
    SELECT gallery_id
    FROM gallery
    WHERE gallery_id='$gallery_id'
    ";

    $checkResult = mysqli_query(
        $conn,
        $checkQuery
    );

    if(
        !$checkResult ||
        mysqli_num_rows($checkResult) == 0
    ){

        echo "<script>
        alert('Gallery post not found.');
        window.location='index.php';
        </script>";

        exit();

    }

    $updateQuery = "
    UPDATE gallery
    SET
        title='$title',
        description='$description',
        category='$category',
        status='$status'
    WHERE gallery_id='$gallery_id'
    ";

    if(!mysqli_query($conn,$updateQuery)){

        echo "Error: ".mysqli_error($conn);
        exit();

    }

    $allowed = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp'
    ];

    $addedImages = 0;

    if(
        isset($_FILES['images']) &&
        isset($_FILES['images']['name']) &&
        is_array($_FILES['images']['name'])
    ){

        $total = count(
            $_FILES['images']['name']
        );

        for(
            $i = 0;
            $i < $total;
            $i++
        ){

            if(
                $_FILES['images']['error'][$i] != 0
            ){

                continue;

            }

            $originalName =
                basename(
                    $_FILES['images']['name'][$i]
                );

            $extension =
                strtolower(
                    pathinfo(
                        $originalName,
                        PATHINFO_EXTENSION
                    )
                );

            if(
                !in_array(
                    $extension,
                    $allowed
                )
            ){

                continue;

            }

            $baseName =
                pathinfo(
                    $originalName,
                    PATHINFO_FILENAME
                );

            $safeName =
                preg_replace(
                    '/[^A-Za-z0-9_-]/',
                    '_',
                    $baseName
                );

            $filename =
                time()
                . "_"
                . $i
                . "_"
                . uniqid()
                . "_"
                . $safeName
                . "."
                . $extension;

            $target =
                "../../uploads/"
                . $filename;

            if(
                move_uploaded_file(
                    $_FILES['images']['tmp_name'][$i],
                    $target
                )
            ){

                $filenameSafe =
                    mysqli_real_escape_string(
                        $conn,
                        $filename
                    );

                $imageQuery = "
                INSERT INTO gallery_images
                (
                    gallery_id,
                    image
                )
                VALUES
                (
                    '$gallery_id',
                    '$filenameSafe'
                )
                ";

                if(
                    mysqli_query(
                        $conn,
                        $imageQuery
                    )
                ){

                    $addedImages++;

                }else{

                    if(
                        file_exists($target)
                    ){

                        unlink($target);

                    }

                }

            }

        }

    }

    addLog(
        $conn,
        $_SESSION['admin_id'],
        "Gallery",
        "Updated gallery: ".$title
    );

    header("Location:index.php");
    exit();

}

header("Location:index.php");
exit();

?>