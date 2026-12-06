
<?php

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];

$success = "";
$error = "";

// Get projects created by the logged-in user
$sql = "SELECT id, title FROM projects
        WHERE created_by = :user_id
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([":user_id" => $user_id]);

$projects = $stmt->fetchAll();

// Save task when form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $project_id = (int)($_POST["project_id"] ?? 0);
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priority = $_POST["priority"] ?? "medium";

    $allowed_priorities = ["low", "medium", "high"];

    if ($title === "") {
        $error = "Task title is required.";

    } elseif (!in_array($priority, $allowed_priorities, true)) {
        $error = "Invalid task priority.";

    } else {

        // Check that the selected project belongs to this user
        $check = $conn->prepare(
            "SELECT id FROM projects
             WHERE id = :project_id AND created_by = :user_id"
        );

        $check->execute([
            ":project_id" => $project_id,
            ":user_id" => $user_id
        ]);

        if (!$check->fetch()) {
            $error = "Please select a valid project.";

        } else {

            $sql = "INSERT INTO tasks
                    (project_id, title, description, priority)
                    VALUES (:project_id, :title, :description, :priority)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":project_id" => $project_id,
                ":title" => $title,
                ":description" => $description,
                ":priority" => $priority
            ]);

            $success = "Task created successfully!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Task - DevConnect</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <h1>Create New Task</h1>

    <p>Add a task to one of your projects.</p>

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

    <?php if (count($projects) > 0): ?>

        <form method="POST" action="">

            <label>Select Project</label>

            <select name="project_id" required>
                <option value="">Choose a project</option>

                <?php foreach ($projects as $project): ?>
                    <option value="<?php echo $project["id"]; ?>">
                        <?php echo htmlspecialchars($project["title"]); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label>Task Title</label>

            <input
                type="text"
                name="title"
                placeholder="Enter task title"
                required
            >

            <label>Task Description</label>

            <textarea
                name="description"
                placeholder="Describe your task"
                rows="4"
            ></textarea>

            <label>Priority</label>

            <select name="priority">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>

            <button type="submit">Create Task</button>

        </form>

    <?php else: ?>

        <h3>No Projects Found</h3>

        <p>Please create a project before adding tasks.</p>

        <a href="../projects/create.php">Create Project</a>

    <?php endif; ?>

    <p>
        <a href="../dashboard/index.php">Back to Dashboard</a>
    </p>

</div>

</body>
</html>
