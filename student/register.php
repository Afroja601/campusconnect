
<?php
session_start();
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a name, valid email and password with at least 6 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO students(name,email,password) VALUES(?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["student_id"] = mysqli_insert_id($conn);
            $_SESSION["student_name"] = $name;
            header("Location: events.php");
            exit;
        } else {
            $error = "This email is already registered.";
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create an Account</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="form-box register-box">

    <h1>Create an Account</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password (minimum 6 characters)</label>
        <input type="password" name="password" minlength="6" required>

        <button type="submit">Register</button>

    </form>

    <p class="register-login">
        Already have an account?
        <a href="../login.php">Login</a>
    </p>

    <a href="../index.php" class="back-home">
        <span>←</span> Back to Home
    </a>

</div>

</body>
</html>
