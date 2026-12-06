
<?php
session_start();

require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";

    } else {

        try {
            $check = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {
                $message = "This email is already registered.";

            } else {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users (name, email, password)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);

                header("Location: login.php?registered=1");
                exit;
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $message = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | DevConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <section class="hero">

        <h1>Create Your <span>DevConnect</span> Account</h1>

        <p>Join your developer community and manage projects together.</p>

        <?php if ($message !== ""): ?>
            <p style="color: red;">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="register.php"
              style="max-width: 400px; margin: auto;">

            <input
                type="text"
                name="name"
                placeholder="Full Name"
                maxlength="100"
                required
                style="width:100%; padding:13px; margin:10px 0;"
            >

            <input
                type="email"
                name="email"
                placeholder="Email Address"
                maxlength="150"
                required
                style="width:100%; padding:13px; margin:10px 0;"
            >

            <input
                type="password"
                name="password"
                placeholder="Password (minimum 8 characters)"
                minlength="8"
                required
                style="width:100%; padding:13px; margin:10px 0;"
            >

            <button type="submit" class="btn"
                    style="border:0; cursor:pointer; width:100%;">
                Create Account
            </button>

        </form>

        <p style="margin-top:20px;">
            Already registered?
            <a href="login.php">Login here</a>
        </p>

    </section>

</body>
</html>
