<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "jewelry_shop";

/* Create connection */
$conn = mysqli_connect($host, $user, $pass, $db);

/* Check connection */
if (!$conn) {
    error_log("DB Connection Failed: " . mysqli_connect_error());
    die("Database connection error. Please try again later.");
}

/* Set charset for emojis & special characters */
mysqli_set_charset($conn, "utf8mb4");
?>
