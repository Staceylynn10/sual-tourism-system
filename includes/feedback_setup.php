<?php
if (!isset($conn) || !$conn) { return; }

$column = mysqli_query($conn, "SHOW COLUMNS FROM feedback LIKE 'item_type'");
if ($column && mysqli_num_rows($column) === 0) {
    mysqli_query($conn, "ALTER TABLE feedback ADD COLUMN item_type VARCHAR(30) NULL AFTER feedback_id");
}
$column = mysqli_query($conn, "SHOW COLUMNS FROM feedback LIKE 'item_id'");
if ($column && mysqli_num_rows($column) === 0) {
    mysqli_query($conn, "ALTER TABLE feedback ADD COLUMN item_id INT NULL AFTER item_type");
}
$column = mysqli_query($conn, "SHOW COLUMNS FROM feedback LIKE 'created_at'");
if ($column && mysqli_num_rows($column) === 0) {
    mysqli_query($conn, "ALTER TABLE feedback ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
}
