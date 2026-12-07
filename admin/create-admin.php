<?php
require_once "../config/db.php";
$count = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM admins"))["n"];
if ($count > 0)
    die("An admin account already exists. Delete this file.");
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO admins(name,email,password) VALUES(?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
        if (mysqli_stmt_execute($stmt))
            $message = "Admin created. Delete admin/create-admin.php now.";
        else
            $message = "Could not create admin.";
    } else {
        $message = "Enter valid details. Password must be at least 6 characters.";
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Create Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="form-box">
        <h1>Create Admin Account</h1>
        <p><?= htmlspecialchars($message) ?></p>
        <form method="post"><label>Name</label><input name="name" required><label>Email</label><input type="email"
                name="email" required><label>Password</label><input type="password" name="password" minlength="6"
                required><button>Create Admin</button></form>
    </div>
</body>

</html>