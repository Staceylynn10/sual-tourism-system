<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['save'])){

    $fname = mysqli_real_escape_string($conn,$_POST['fname']);
    $middle_name = mysqli_real_escape_string($conn,$_POST['middle_name']);
    $lname = mysqli_real_escape_string($conn,$_POST['lname']);
    $suffix = mysqli_real_escape_string($conn,$_POST['suffix']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn,$_POST['role']);

    // Default profile picture
    $photo = "default.png";

    // Upload profile picture
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){

        $targetDir = "../../assets/images/users/";

        if(!is_dir($targetDir)){
            mkdir($targetDir,0777,true);
        }

        $filename = time()."_".basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir.$filename;

        if(move_uploaded_file($_FILES["photo"]["tmp_name"],$targetFile)){
            $photo = $filename;
        }

    }

    // Check username
    $checkUsername = mysqli_query($conn,"
        SELECT *
        FROM admins
        WHERE username='$username'
    ");

    if(mysqli_num_rows($checkUsername)>0){

        echo "<script>
        alert('Username already exists.');
        window.location='add.php';
        </script>";
        exit();

    }

    // Check email
    $checkEmail = mysqli_query($conn,"
        SELECT *
        FROM admins
        WHERE email='$email'
    ");

    if(mysqli_num_rows($checkEmail)>0){

        echo "<script>
        alert('Email already exists.');
        window.location='add.php';
        </script>";
        exit();

    }

    $query = "
    INSERT INTO admins
    (
        fname,
        middle_name,
        lname,
        suffix,
        username,
        email,
        photo,
        password,
        role
    )
    VALUES
    (
        '$fname',
        '$middle_name',
        '$lname',
        '$suffix',
        '$username',
        '$email',
        '$photo',
        '$password',
        '$role'
    )";

    if(mysqli_query($conn,$query)){

        addLog(
            $conn,
            $_SESSION['admin_id'],
            "Users",
            "Added user: ".$fname." ".$lname
        );

        header("Location:index.php");
        exit();

    }else{

        echo mysqli_error($conn);

    }

}

?>