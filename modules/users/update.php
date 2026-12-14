<?php

include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/log.php";

if(isset($_POST['update'])){

    $admin_id = mysqli_real_escape_string($conn,$_POST['admin_id']);

    $fname = mysqli_real_escape_string($conn,$_POST['fname']);
    $middle_name = mysqli_real_escape_string($conn,$_POST['middle_name']);
    $lname = mysqli_real_escape_string($conn,$_POST['lname']);
    $suffix = mysqli_real_escape_string($conn,$_POST['suffix']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $role = mysqli_real_escape_string($conn,$_POST['role']);

    $password = $_POST['password'];

   
    $check = mysqli_query($conn,"
        SELECT *
        FROM admins
        WHERE email='$email'
        AND admin_id != '$admin_id'
    ");

    if(mysqli_num_rows($check)>0){

        echo "<script>
        alert('Email already exists.');
        window.history.back();
        </script>";

        exit();

    }


    $old = mysqli_query($conn,"
        SELECT photo
        FROM admins
        WHERE admin_id='$admin_id'
    ");

    $oldData = mysqli_fetch_assoc($old);

    $photo = $oldData['photo'];


    if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){

        $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

        $photo = time().".".$extension;

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "../../assets/images/users/".$photo
        );

        if(
            !empty($oldData['photo']) &&
            $oldData['photo'] != "default.png" &&
            file_exists("../../assets/images/users/".$oldData['photo'])
        ){
            unlink("../../assets/images/users/".$oldData['photo']);
        }

    }


    if(empty($password)){

        $query = "
        UPDATE admins SET

            fname='$fname',
            middle_name='$middle_name',
            lname='$lname',
            suffix='$suffix',
            email='$email',
            role='$role',
            photo='$photo'

        WHERE admin_id='$admin_id'
        ";

    }else{

        $password = password_hash($password,PASSWORD_DEFAULT);

        $query = "
        UPDATE admins SET

            fname='$fname',
            middle_name='$middle_name',
            lname='$lname',
            suffix='$suffix',
            email='$email',
            password='$password',
            role='$role',
            photo='$photo'

        WHERE admin_id='$admin_id'
        ";

    }

    if(mysqli_query($conn,$query)){

        addLog(
            $conn,
            $_SESSION['admin_id'],
            "Users",
            "Updated user: ".$fname." ".$lname
        );

        header("Location:index.php");
        exit();

    }else{

        echo mysqli_error($conn);

    }

}

?>