<?php

session_start();

include "../includes/db.php";
include "../includes/log.php";

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username='$username'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1){

    $admin = mysqli_fetch_assoc($result);

    if(password_verify($password, $admin['password'])){

        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['fname'] = $admin['fname'];
        $_SESSION['lname'] = $admin['lname'];
        $_SESSION['role'] = $admin['role'];


        mysqli_query($conn,"
INSERT INTO user_logs
(
    admin_id,
    module,
    action
)
VALUES
(
    '".$admin['admin_id']."',
    'Authentication',
    'Logged in'
)
"); 

        addLog(
            $conn,
            $_SESSION['admin_id'],
            "Authentication",
            "Logged in"
        );

        header("Location: dashboard.php");
        exit();

    }else{

        header("Location: login.php?error=1");
        exit();

    }

}else{

    header("Location: login.php?error=1");
    exit();

}

?>