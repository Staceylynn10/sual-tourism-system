<?php

session_start();

include_once __DIR__ . "/config.php";

if (!isset($_SESSION['admin_id'])) {

    header("Location: " . BASE_URL . "/admin/login.php");
    exit();

}

?>