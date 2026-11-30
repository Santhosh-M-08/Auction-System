<?php

$conn = mysqli_connect(
    getenv("DB_HOST") ?: "localhost",
    getenv("DB_USER") ?: "root",
    getenv("DB_PASSWORD") ?: "",
    getenv("DB_NAME") ?: "bidhub"
);

if(!$conn) {

    die("Connection Failed: " . mysqli_connect_error());
}

if(session_status() == PHP_SESSION_NONE) {

    session_start();
}

@include 'cron/send_queue.php';

?>

