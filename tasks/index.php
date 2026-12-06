
<?php

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];

// Get tasks belonging to the logged-in user's projects
$sql = "SELECT
            tasks.id,
            tasks.title,
            tasks.description,
            tasks.priority,
            tasks.status,
            tasks.created_at,
            projects.title AS project_title
        FROM tasks
        INNER JOIN projects
        ON tasks.project_id = projects.id
        WHERE projects.created_by = :user_id
        ORDER BY tasks.created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $user_id
]);

$tasks = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - DevConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h1>My Tasks</h1>
    <p>View all tasks from your projects.</p>

    <div class="project-actions">
        <a href="create.php" class="project-btn">+ Create New Task</a>
        <a href="../dashboard/index.php" class="back-btn">Back to Dashboard</a>
    </div>

    <?php if (count($tasks) > 0): ?>

        <div class="table-wrapper">
            <table class="project-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Task Title</th>
                        <th>Project</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tasks as $task): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($task["id"]); ?></td>

                            <td>
                                <strong><?php echo htmlspecialchars($task["title"]); ?></strong>
                                <br>
                                <small><?php echo htmlspecialchars($task["description"] ?? ""); ?></small>
                            </td>

                            <td><?php echo htmlspecialchars($task["project_title"]); ?></td>

                            <td><?php echo htmlspecialchars(ucfirst($task["priority"])); ?></td>

                            <td>
                                <form method="POST" action="update_status.php">

                                    <input type="hidden" name="task_id"
                                           value="<?php echo (int)$task["id"]; ?>">

                                    <select name="status">

                                        <option value="todo"
                                            <?php echo $task["status"] === "todo" ? "selected" : ""; ?>>
                                            To Do
                                        </option>

                                        <option value="in_progress"
                                            <?php echo $task["status"] === "in_progress" ? "selected" : ""; ?>>
                                            In Progress
                                        </option>

                                        <option value="completed"
                                            <?php echo $task["status"] === "completed" ? "selected" : ""; ?>>
                                            Completed
                                        </option>

                                    </select>

                                    <button type="submit">Update</button>

                                </form>
                            </td>

                            <td><?php echo htmlspecialchars($task["created_at"]); ?></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php else: ?>

        <div class="empty-projects">
            <h3>No Tasks Found</h3>
            <p>You have not created any tasks yet.</p>
            <a href="create.php" class="project-btn">Create Your First Task</a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
