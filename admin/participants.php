<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit;
}
$id = (int) ($_GET["id"] ?? 0);
$eventStmt = mysqli_prepare($conn, "SELECT event_name FROM events WHERE event_id=?");
mysqli_stmt_bind_param($eventStmt, "i", $id);
mysqli_stmt_execute($eventStmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($eventStmt));
if (!$event)
    die("Event not found.");
$stmt = mysqli_prepare($conn, "SELECT s.name,s.email,r.registered_at FROM registrations r JOIN students s ON s.student_id=r.student_id WHERE r.event_id=? ORDER BY r.registered_at DESC");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$participants = mysqli_stmt_get_result($stmt);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Participants</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <main class="container"><div class="page-top">

    <a class="back-link" href="dashboard.php">
        ← Dashboard
    </a>

</div>
        <h1>Participants: <?= htmlspecialchars($event["event_name"]) ?></h1>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered At</th>
                </tr><?php while ($p = mysqli_fetch_assoc($participants)): ?>
                    <tr>
                        <td><?= htmlspecialchars($p["name"]) ?></td>
                        <td><?= htmlspecialchars($p["email"]) ?></td>
                        <td><?= htmlspecialchars($p["registered_at"]) ?></td>
                    </tr><?php endwhile; ?>
            </table>
        </div>
    </main>
</body>

</html>