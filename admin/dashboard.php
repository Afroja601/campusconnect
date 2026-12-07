
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit;
}

function total($conn, $sql)
{
    $r = mysqli_query($conn, $sql);
    return $r ? (int) mysqli_fetch_assoc($r)["n"] : 0;
}

$eventsCount = total($conn, "SELECT COUNT(*) n FROM events");
$studentsCount = total($conn, "SELECT COUNT(*) n FROM students");
$bookingCount = total($conn, "SELECT COUNT(*) n FROM registrations");

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header>
        <a class="brand" href="dashboard.php">CampusConnect Admin</a>

        <nav class="admin-nav">
            <a href="add-event.php" class="admin-launch">
                + Launch Event
            </a>

            <a href="../logout.php" class="admin-logout">
                Logout
            </a>
        </nav>
    </header>

    <main class="container">

        <h1>Admin Dashboard</h1>

        <div class="grid">

            <div class="card">
                <h2><?= $eventsCount ?></h2>
                <p>Total Events</p>
            </div>

            <div class="card">
                <h2><?= $studentsCount ?></h2>
                <p>Students</p>
            </div>

            <div class="card">
                <h2><?= $bookingCount ?></h2>
                <p>Bookings</p>
            </div>

        </div>

        <p>
            <a class="button" href="add-event.php">
                + Launch New Event
            </a>
        </p>

        <h2>Manage Events</h2>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Participants</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($e = mysqli_fetch_assoc($events)): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($e["event_name"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($e["event_date"]) ?>
                            </td>

                            <td>
                                <span class="status-badge <?= $e["status"] === "published" ? "status-published" : "status-draft" ?>">
                                    <?= htmlspecialchars(ucfirst($e["status"])) ?>
                                </span>
                            </td>

                            <td>
                                <a class="participants-link"
                                   href="participants.php?id=<?= (int) $e["event_id"] ?>">
                                    View Participants
                                </a>
                            </td>

                            <td class="actions">

                                <a
                                    class="action-edit"
                                    href="edit-event.php?id=<?= (int) $e["event_id"] ?>">
                                    Edit
                                </a>

                                <form
                                    class="inline"
                                    method="post"
                                    action="delete-event.php"
                                    onsubmit="return confirm('Delete this event and its bookings?')">

                                    <input
                                        type="hidden"
                                        name="event_id"
                                        value="<?= (int) $e["event_id"] ?>">

                                    <button type="submit" class="action-delete">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
