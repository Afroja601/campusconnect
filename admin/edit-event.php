<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit;
}
$id = (int) ($_GET["id"] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE event_id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$e = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$e)
    die("Event not found.");
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["event_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $date = $_POST["event_date"] ?? "";
    $time = $_POST["event_time"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $capacity = (int) ($_POST["capacity"] ?? 0);
    $category = trim($_POST["category"] ?? "");
    $open = trim($_POST["open_to"] ?? "");
    $status = $_POST["status"] ?? "published";
    if (!$name || !$description || !$date || !$time || !$location || $capacity < 1 || !$category || !$open || !in_array($status, ["draft", "published"], true)) {
        $error = "Please complete all fields.";
    } else {
        $u = mysqli_prepare($conn, "UPDATE events SET event_name=?,description=?,event_date=?,event_time=?,location=?,capacity=?,category=?,open_to=?,status=? WHERE event_id=?");
        mysqli_stmt_bind_param($u, "sssssisssi", $name, $description, $date, $time, $location, $capacity, $category, $open, $status, $id);
        if (mysqli_stmt_execute($u)) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Could not update event.";
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Event</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="form-box">
        <h1>Edit Event</h1><?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post"><label>Event Name</label><input name="event_name"
                value="<?= htmlspecialchars($e["event_name"]) ?>" required><label>Description</label><textarea
                name="description"
                required><?= htmlspecialchars($e["description"]) ?></textarea><label>Date</label><input type="date"
                name="event_date" value="<?= htmlspecialchars($e["event_date"]) ?>" required><label>Time</label><input
                type="time" name="event_time" value="<?= htmlspecialchars($e["event_time"]) ?>"
                required><label>Location</label><input name="location" value="<?= htmlspecialchars($e["location"]) ?>"
                required><label>Capacity</label><input type="number" name="capacity" min="1"
                value="<?= (int) $e["capacity"] ?>" required><label>Category</label><input name="category"
                value="<?= htmlspecialchars($e["category"]) ?>" required><label>Open To</label><input name="open_to"
                value="<?= htmlspecialchars($e["open_to"]) ?>" required><label>Status</label><select name="status">
                <option value="published" <?= $e["status"] === "published" ? "selected" : "" ?>>Published</option>
                <option value="draft" <?= $e["status"] === "draft" ? "selected" : "" ?>>Draft</option>
            </select><button>Update Event</button></form><a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>

</html>