<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['save'])){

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

    if(
        !isset($_FILES['images']) ||
        empty($_FILES['images']['name'][0])
    ){

        echo "<script>
        alert('Please select at least one image.');
        history.back();
        </script>";

        exit();

    }

    $allowed = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp'
    ];

    $totalFiles =
        count($_FILES['images']['name']);

    $validFiles = [];

    for(
        $i = 0;
        $i < $totalFiles;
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

        $validFiles[] = $i;

    }

    if(count($validFiles) == 0){

        echo "<script>
        alert('No valid image files were selected.');
        history.back();
        </script>";

        exit();

    }

    $query = "
    INSERT INTO gallery
    (
        title,
        description,
        image,
        category,
        status
    )
    VALUES
    (
        '$title',
        '$description',
        '',
        '$category',
        '$status'
    )
    ";

    if(!mysqli_query($conn,$query)){

        echo "Error: " . mysqli_error($conn);
        exit();

    }

    $gallery_id =
        mysqli_insert_id($conn);

    $savedCount = 0;

    foreach($validFiles as $i){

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
            . "_gallery_"
            . uniqid()
            . "_"
            . $i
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

                if($savedCount == 0){

                    mysqli_query(
                        $conn,
                        "
                        UPDATE gallery
                        SET image='$filenameSafe'
                        WHERE gallery_id='$gallery_id'
                        "
                    );

                }

                $savedCount++;

            }else{

                if(file_exists($target)){
                    unlink($target);
                }

            }

        }

    }

    if($savedCount > 0){

        addLog(
            $conn,
            $_SESSION['admin_id'],
            "Gallery",
            "Added gallery: ".$title
            ." with ".$savedCount
            ." image"
            .($savedCount > 1 ? "s" : "")
        );

        header(
            "Location:index.php"
        );

        exit();

    }else{

        mysqli_query(
            $conn,
            "
            DELETE FROM gallery
            WHERE gallery_id='$gallery_id'
            "
        );

        echo "<script>
        alert('No images were saved.');
        history.back();
        </script>";

        exit();

    }

}

?>