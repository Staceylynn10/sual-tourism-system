<?php

session_start();
include "../includes/db.php";

if(isset($_SESSION['admin_id'])){

    mysqli_query($conn,"
    INSERT INTO user_logs
    (
        admin_id,
        module,
        action
    )
    VALUES
    (
        '".$_SESSION['admin_id']."',
        'Authentication',
        'Logged out'
    )
    ");

}

session_unset();
session_destroy();

header("Location: login.php");
exit();

?>