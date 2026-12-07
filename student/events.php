
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: ../index.php");
    exit;
}

$q = trim($_GET["q"] ?? "");

$sql = "SELECT * FROM events WHERE status='published' AND event_date >= CURDATE()";
$params = [];
$types = "";

if ($q !== "") {
    $sql .= " AND (event_name LIKE ? OR category LIKE ? OR location LIKE ?)";
    $like = "%" . $q . "%";
    $params = [$like, $like, $like];
    $types = "sss";
}

$sql .= " ORDER BY event_date,event_time";

$stmt = mysqli_prepare($conn, $sql);

if ($types) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$events = mysqli_stmt_get_result($stmt);
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Available Events</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header>
        <a class="brand" href="events.php">CampusConnect</a>

        <nav class="student-nav">

            <span class="user-badge">
                <span class="user-icon">👤</span>
                <?= htmlspecialchars($_SESSION["student_name"]) ?>
            </span>

            <a class="nav-events" href="bookings.php">
                My Registered Events
            </a>

            <a class="nav-logout" href="../logout.php">
                Logout
            </a>

        </nav>
    </header>

    <main class="container">

        <h1>Available Events</h1>

        <form class="toolbar" method="get">

            <input
                name="q"
                value="<?= htmlspecialchars($q) ?>"
                placeholder="Search event, category or location"
            >

            <button type="submit">Search</button>

            <a class="button secondary" href="events.php">Clear</a>

        </form>

        <div class="grid">

            <?php if (mysqli_num_rows($events)): ?>

                <?php while ($e = mysqli_fetch_assoc($events)): ?>

                    <article class="card">

                        <h3><?= htmlspecialchars($e["event_name"]) ?></h3>

                        <p class="muted">
                            <?= htmlspecialchars($e["category"]) ?>
                        </p>

                        <p>
                            <?= nl2br(htmlspecialchars($e["description"])) ?>
                        </p>

                        <p>
                            Date: <?= htmlspecialchars($e["event_date"]) ?>
                            | Time: <?= htmlspecialchars($e["event_time"]) ?>
                        </p>

                        <p>
                            Location: <?= htmlspecialchars($e["location"]) ?>
                        </p>

                        <p>
                            Open to: <?= htmlspecialchars($e["open_to"]) ?>
                        </p>

                        <a class="button" href="book.php?id=<?= (int) $e["event_id"] ?>">
                            Book Event
                        </a>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No published upcoming events found.</p>

            <?php endif; ?>

        </div>

    </main>

</body>
</html>
