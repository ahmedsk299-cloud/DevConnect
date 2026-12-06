<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";
?>
<?php

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM projects
        WHERE created_by = :user_id
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $user_id
]);

$projects = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Projects - DevConnect</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="container">

        <h1>My Projects</h1>

        <p>Manage and view your projects here.</p>

        <div class="project-actions">
            <a href="create.php" class="project-btn">
                + Create New Project
            </a>

            <a href="../dashboard/index.php" class="back-btn">
                Back to Dashboard
            </a>
        </div>

        <?php if (count($projects) > 0): ?>

            <div class="table-wrapper">

                <table class="project-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Project Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($projects as $project): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($project["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($project["title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($project["description"] ?? ""); ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?php echo htmlspecialchars(ucfirst($project["status"])); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($project["created_at"]); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-projects">
                <h3>No Projects Found</h3>

                <p>You have not created any projects yet.</p>

                <a href="create.php" class="project-btn">
                    Create Your First Project
                </a>
            </div>

        <?php endif; ?>

    </div>

</body>
</html>
