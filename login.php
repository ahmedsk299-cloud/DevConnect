
<?php
session_start();

require_once "config/database.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard/index.php");
    exit;
}

$message = "";

if (isset($_GET["registered"])) {
    $message = "Registration successful! Please login.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $message = "Please enter your email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, role
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];

            header("Location: dashboard/index.php");
            exit;

        } else {
            $message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DevConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<section class="hero">

    <h1>Welcome <span>Back!</span></h1>
    <p>Login to your DevConnect account.</p>

    <?php if ($message !== ""): ?>
        <p>
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php"
          style="max-width:400px; margin:auto;">

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
            style="width:100%; padding:13px; margin:10px 0;"
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
            style="width:100%; padding:13px; margin:10px 0;"
        >

        <button type="submit" class="btn"
                style="width:100%; border:0; cursor:pointer;">
            Login
        </button>

    </form>

    <p style="margin-top:20px;">
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</section>

</body>
</html>
