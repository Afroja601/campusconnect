<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["event_id"] ?? 0);
    $stmt = mysqli_prepare($conn, "DELETE FROM events WHERE event_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
header("Location: dashboard.php");
exit;
?>