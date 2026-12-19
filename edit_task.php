<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["task_id"])) {
    header("Location: tasks_teacher.php");
    exit();
}

$teacher_id = (int)$_SESSION['user_id'];
$task_id = (int)$_GET["task_id"];
$query = "SELECT * FROM tasks WHERE id = ? AND teacher_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $task_id, $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();

if (!$task) {
    header("Location: tasks_teacher.php?error=Task not found or unauthorized.");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? '');
    $description = trim($_POST["description"] ?? '');
    $due_date = $_POST["due_date"] ?? '';

    $updateQuery = "UPDATE tasks SET title = ?, description = ?, due_date = ? WHERE id = ? AND teacher_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("sssii", $title, $description, $due_date, $task_id, $teacher_id);

    if ($stmt->execute()) {
        header("Location: tasks_teacher.php?success=Task updated.");
        exit();
    } else {
        echo "Error updating task.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2.1">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="workspace-shell">
        <section class="bento-card panel-card" style="max-width:720px;margin:0 auto;width:100%;">
            <div class="page-head">
                <div>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        <span>Task Editor</span>
                    </span>
                    <h2>Edit <span class="heading-light">Task</span></h2>
                </div>
                <a href="tasks_teacher.php" class="btn btn-secondary btn-sm">&larr; Back to Tasks</a>
            </div>

            <form action="edit_task.php?task_id=<?= $task_id; ?>" method="POST">
                <div class="field">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($task['title']); ?>" required>
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required><?= htmlspecialchars($task['description']); ?></textarea>
                </div>

                <div class="field">
                    <label for="due_date">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="<?= htmlspecialchars($task['due_date']); ?>" required>
                </div>

                <div class="profile-actions-row">
                    <a href="tasks_teacher.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Update Task &rarr;</button>
                </div>
            </form>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
