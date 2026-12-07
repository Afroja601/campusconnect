<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "campusconnect";

$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    die("Database connection failed. Check config/db.php and make sure MySQL is running.");
}
mysqli_set_charset($conn, "utf8mb4");
?>