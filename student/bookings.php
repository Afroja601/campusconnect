<?php
session_start(); require_once "../config/db.php";
if (!isset($_SESSION["student_id"])) { header("Location: ../index.php"); exit; }
$id=(int)$_SESSION["student_id"];
$stmt=mysqli_prepare($conn,"SELECT r.registration_id,e.* FROM registrations r JOIN events e ON e.event_id=r.event_id WHERE r.student_id=? ORDER BY e.event_date DESC");
mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt); $rows=mysqli_stmt_get_result($stmt);
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>My Registered Events</title><link rel="stylesheet" href="../css/style.css"></head><body>
<header><a class="brand" href="events.php">CampusConnect</a><nav><a href="events.php">Find Events</a><a href="../logout.php">Logout</a></nav></header>
<main class="container"><h1>My Registered Events</h1><div class="grid">
<?php if(mysqli_num_rows($rows)): while($e=mysqli_fetch_assoc($rows)): ?>
<article class="card"><h3><?= htmlspecialchars($e["event_name"]) ?></h3><p><?= htmlspecialchars($e["event_date"]) ?> · <?= htmlspecialchars($e["event_time"]) ?></p><p><?= htmlspecialchars($e["location"]) ?></p>
<?php if($e["event_date"] >= date("Y-m-d")): ?><form method="post" action="unregister.php" onsubmit="return confirm('Unregister from this event?')"><input type="hidden" name="registration_id" value="<?= (int)$e["registration_id"] ?>"><button class="danger">Unregister</button></form><?php else: ?><p class="muted">Past event</p><?php endif; ?>
</article>
<?php endwhile; else: ?><p>You have not registered for any events.</p><?php endif; ?>
</div></main></body></html>