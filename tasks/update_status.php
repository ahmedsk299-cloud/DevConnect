
<?php

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $task_id = (int)($_POST["task_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    // Allow only these three statuses
    $allowed_status = ["todo", "in_progress", "completed"];

    if ($task_id <= 0 || !in_array($status, $allowed_status, true)) {
        exit("Invalid task or status.");
    }

    // Update only tasks belonging to the logged-in user's projects
    $sql = "UPDATE tasks
            SET status = :status
            WHERE id = :task_id
            AND project_id IN (
                SELECT id FROM projects
                WHERE created_by = :user_id
            )";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":status" => $status,
        ":task_id" => $task_id,
        ":user_id" => $user_id
    ]);

    header("Location: index.php?updated=1");
    exit;

}

header("Location: index.php");
exit;

?>
