<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["student_id"])) { header("Location: ../index.php"); exit; }
$id=(int)($_GET["id"] ?? 0);
$stmt=mysqli_prepare($conn,"SELECT * FROM events WHERE event_id=? AND status='published' AND event_date>=CURDATE()");
mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt);
$event=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$event) { die("Event is not available. <a href='events.php'>Back to events</a>"); }
$msg="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $countStmt=mysqli_prepare($conn,"SELECT COUNT(*) AS total FROM registrations WHERE event_id=?");
    mysqli_stmt_bind_param($countStmt,"i",$id); mysqli_stmt_execute($countStmt);
    $count=(int)mysqli_fetch_assoc(mysqli_stmt_get_result($countStmt))["total"];
    if ($count >= (int)$event["capacity"]) {
        $msg="This event is full.";
    } else {
        $student=(int)$_SESSION["student_id"];
        $bookStmt=mysqli_prepare($conn,"INSERT IGNORE INTO registrations(student_id,event_id) VALUES(?,?)");
        mysqli_stmt_bind_param($bookStmt,"ii",$student,$id); mysqli_stmt_execute($bookStmt);
        $msg=mysqli_stmt_affected_rows($bookStmt) ? "Event booked successfully." : "You have already booked this event.";
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Book Event</title><link rel="stylesheet" href="../css/style.css"></head><body>
<main class="form-box"><h1><?= htmlspecialchars($event["event_name"]) ?></h1><p><?= nl2br(htmlspecialchars($event["description"])) ?></p><p>Date: <?= htmlspecialchars($event["event_date"]) ?> | <?= htmlspecialchars($event["event_time"]) ?></p><p>Location: <?= htmlspecialchars($event["location"]) ?></p><p>Capacity: <?= (int)$event["capacity"] ?></p>
<?php if($msg): ?><p class="success"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<form method="post"><button>Confirm Booking</button></form><p><a href="events.php">Back to Events</a> | <a href="bookings.php">My Registered Events</a></p></main></body></html>