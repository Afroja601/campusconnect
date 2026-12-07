<?php
session_start(); require_once "../config/db.php";
if (!isset($_SESSION["student_id"])) { header("Location: ../index.php"); exit; }
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $rid=(int)($_POST["registration_id"] ?? 0);
    $sid=(int)$_SESSION["student_id"];
    $stmt=mysqli_prepare($conn,"DELETE FROM registrations WHERE registration_id=? AND student_id=?");
    mysqli_stmt_bind_param($stmt,"ii",$rid,$sid); mysqli_stmt_execute($stmt);
}
header("Location: bookings.php"); exit;
?>