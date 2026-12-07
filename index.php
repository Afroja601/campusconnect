<?php
session_start();
require_once "config/db.php";

/* Already logged-in users go to their own dashboard */
if (isset($_SESSION["admin_id"])) {
    header("Location: admin/dashboard.php");
    exit;
}
if (isset($_SESSION["student_id"])) {
    header("Location: student/events.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Please enter a valid email and password.";
    } else {
        /*
         * Check Admin first. If credentials match an admin,
         * automatically open the Admin Dashboard.
         */
        $stmt = mysqli_prepare(
            $conn,
            "SELECT admin_id, name, password FROM admins WHERE email = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($admin && password_verify($password, $admin["password"])) {
            session_regenerate_id(true);
            $_SESSION["admin_id"] = $admin["admin_id"];
            $_SESSION["admin_name"] = $admin["name"];
            header("Location: admin/dashboard.php");
            exit;
        }

        /*
         * If not an admin, check Student automatically.
         */
        $stmt = mysqli_prepare(
            $conn,
            "SELECT student_id, name, password FROM students WHERE email = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($student && password_verify($password, $student["password"])) {
            session_regenerate_id(true);
            $_SESSION["student_id"] = $student["student_id"];
            $_SESSION["student_name"] = $student["name"];
            header("Location: student/events.php");
            exit;
        }

        $error = "Email or password is incorrect.";
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | CampusConnect</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <main class="login-page">
        <section class="login-box">
            <h1>CampusConnect</h1>
            <p class="login-subtitle">
                Access your campus events and activities
            </p>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post" action="index.php">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <button class="button full" type="submit">Login</button>
            </form>

            <p>Don't have an account? <a href="student/register.php">Create an account</a></p>
        </section>
    </main>
</body>

</html>