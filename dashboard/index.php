
<?php

require_once "../includes/auth.php";
require_once "../config/database.php";

$stmt = $conn->prepare(
    "SELECT name, email, role
     FROM users
     WHERE id = ?"
);

$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();

$user_id = $_SESSION["user_id"];

// Count total projects
$project_sql = "SELECT COUNT(*) FROM projects
                WHERE created_by = :user_id";

$project_stmt = $conn->prepare($project_sql);
$project_stmt->execute([":user_id" => $user_id]);

$total_projects = $project_stmt->fetchColumn();


// Count total tasks
$task_sql = "SELECT COUNT(*)
             FROM tasks
             INNER JOIN projects
             ON tasks.project_id = projects.id
             WHERE projects.created_by = :user_id";

$task_stmt = $conn->prepare($task_sql);
$task_stmt->execute([":user_id" => $user_id]);

$total_tasks = $task_stmt->fetchColumn();


// Count completed tasks
$completed_sql = "SELECT COUNT(*)
                  FROM tasks
                  INNER JOIN projects
                  ON tasks.project_id = projects.id
                  WHERE projects.created_by = :user_id
                  AND tasks.status = 'completed'";

$completed_stmt = $conn->prepare($completed_sql);
$completed_stmt->execute([":user_id" => $user_id]);

$completed_tasks = $completed_stmt->fetchColumn();

if (!$user) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | DevConnect</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <nav class="navbar">
        <a href="../index.php" class="logo">DevConnect.</a>

        <a href="../logout.php" class="btn">
            Logout
        </a>
    </nav>

    <section class="hero">

        <h1>
            Welcome,
            <span>
                <?= htmlspecialchars($user["name"], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </h1>

        <p>You are successfully logged in to DevConnect.</p>

        <div class="dashboard-stats">

    <div class="stat-card">
        <h3>Total Projects</h3>
        <h2><?php echo $total_projects; ?></h2>
    </div>

    <div class="stat-card">
        <h3>Total Tasks</h3>
        <h2><?php echo $total_tasks; ?></h2>
    </div>

    <div class="stat-card">
        <h3>Completed Tasks</h3>
        <h2><?php echo $completed_tasks; ?></h2>
    </div>

</div>

        <div class="feature-grid">

            <div class="feature-card">
                <h3>Your Profile</h3>
                <p>
                    Name:
                    <?= htmlspecialchars($user["name"], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p>
                    Email:
                    <?= htmlspecialchars($user["email"], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p>
                    Role:
                    <?= htmlspecialchars($user["role"], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

            <div class="feature-card">
                <h3>Projects</h3>
                <p>Project management will be added next.</p>
            </div>

            <div class="feature-card">
                <h3>Tasks</h3>
                <p>Task tracking will be added next.</p>
            </div>

            <div class="feature-card">
                <h3>Team</h3>
                <p>Team collaboration will be added next.</p>
            </div>

        </div>
<div class="project-actions">

    <a href="../projects/index.php" class="project-btn">
        View My Projects
    </a>

    <a href="../projects/create.php" class="project-btn">
        + Create Project
    </a>

    <a href="../tasks/create.php" class="project-btn">
        + Create Task
    </a>

    <a href="../tasks/index.php" class="project-btn">
        View My Tasks
    </a>

    <a href="../assistant/index.php" class="project-btn">
        Task Assistant
    </a>

</div>
      

    </section>

</body>
</html>
