
<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = $_POST["status"] ?? "planning";

    $allowed_status = ["planning", "active", "completed"];

    if ($title === "") {
        $error = "Project title is required.";
    } elseif (!in_array($status, $allowed_status, true)) {
        $error = "Invalid project status.";
    } else {
        try {
            $sql = "INSERT INTO projects
                    (title, description, status, created_by)
                    VALUES (:title, :description, :status, :created_by)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":title" => $title,
                ":description" => $description,
                ":status" => $status,
                ":created_by" => $_SESSION["user_id"]
            ]);

            $success = "Project created successfully!";

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Unable to create project. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project - DevConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">
        <h1>Create New Project</h1>
        <p>Enter your project details below.</p>

        <?php if ($success): ?>
            <p style="color: green;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Project Title</label>
            <input
                type="text"
                name="title"
                placeholder="Enter project title"
                required
            >

            <label>Project Description</label>
            <textarea
                name="description"
                placeholder="Describe your project"
                rows="5"
            ></textarea>

            <label>Project Status</label>
            <select name="status">
                <option value="planning">Planning</option>
                <option value="active">Active</option>
                <option value="completed">Completed</option>
            </select>

            <button type="submit">Create Project</button>

        </form>

        <p>
            <a href="../dashboard/index.php">Back to Dashboard</a>
            <a href="index.php">View All Projects</a>
        </p>
    </div>

</body>
</html>
