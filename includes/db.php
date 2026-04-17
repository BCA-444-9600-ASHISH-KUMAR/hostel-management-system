<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "hostel_db";

$conn = mysqli_connect($servername, $username, $password, $database, 3307);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
