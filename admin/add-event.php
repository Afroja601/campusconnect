<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit;
}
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
        $stmt = mysqli_prepare($conn, "INSERT INTO events(event_name,description,event_date,event_time,location,capacity,category,open_to,status) VALUES(?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sssssisss", $name, $description, $date, $time, $location, $capacity, $category, $open, $status);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Could not create event.";
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Launch Event</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="form-box">
        <h1>Launch New Event</h1><?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post"><label>Event Name</label><input name="event_name"
                required><label>Description</label><textarea name="description"
                required></textarea><label>Date</label><input type="date" name="event_date" min="<?= date("Y-m-d") ?>"
                required><label>Time</label><input type="time" name="event_time" required><label>Location</label><input
                name="location" required><label>Capacity</label><input type="number" name="capacity" min="1"
                required><label>Category</label><input name="category" placeholder="Workshop, Seminar, Sports..."
                required><label>Open To</label><input name="open_to" placeholder="All Students, CSE Students..."
                required><label>Status</label><select name="status">
                <option value="published">Launch / Publish</option>
                <option value="draft">Save as Draft</option>
            </select><button>Save Event</button></form><a href="dashboard.php" class="back-dashboard">
            ← Back to Dashboard
        </a>
</body>

</html>