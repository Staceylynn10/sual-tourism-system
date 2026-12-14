<?php

function addLog($conn, $admin_id, $module, $action){

    $admin_id = mysqli_real_escape_string($conn, $admin_id);
    $module = mysqli_real_escape_string($conn, $module);
    $action = mysqli_real_escape_string($conn, $action);

    mysqli_query($conn,"
        INSERT INTO user_logs
        (
            admin_id,
            module,
            action
        )
        VALUES
        (
            '$admin_id',
            '$module',
            '$action'
        )
    ");

    
}