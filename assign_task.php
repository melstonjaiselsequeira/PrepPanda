<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];

// Fetch teacher's group ID
$group_query = $conn->prepare("SELECT id FROM `groups` WHERE teacher_id = ?");
$group_query->bind_param("i", $teacher_id);
$group_query->execute();
$group_result = $group_query->get_result();
$group = ($group_result->num_rows > 0) ? $group_result->fetch_assoc()['id'] : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    $student_check = $conn->prepare("SELECT id FROM users WHERE id = ? AND group_id = ? AND role = 'student'");
    $student_check->bind_param("ii", $student_id, $group);
    $student_check->execute();
    $student_result = $student_check->get_result();

    if ($student_result->num_rows > 0) {
        $query = "INSERT INTO tasks (teacher_id, student_id, title, description, due_date, group_id) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iisssi", $teacher_id, $student_id, $title, $description, $due_date, $group);

        if ($stmt->execute()) {
            header("Location: tasks_teacher.php?success=Task assigned successfully.");
            exit();
        } else {
            $error_message = "Failed to assign task.";
        }
    } else {
        $error_message = "Invalid student selection.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Task &mdash; PrepPanda</title>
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
                        <span>Direct Assignment</span>
                    </span>
                    <h2>Assign <span class="heading-light">Task</span></h2>
                </div>
                <a href="tasks_teacher.php" class="btn btn-secondary btn-sm">&larr; Back to Tasks</a>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="error"><?= htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <form action="assign_task.php" method="POST">
                <div class="form-grid-2">
                    <div class="field">
                        <label for="student_id">Student</label>
                        <select id="student_id" name="student_id" required>
                            <?php
                            $student_query = $conn->prepare("SELECT id, name FROM users WHERE group_id = ? AND role = 'student'");
                            $student_query->bind_param("i", $group);
                            $student_query->execute();
                            $result = $student_query->get_result();

                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . (int)$row['id'] . "'>" . htmlspecialchars($row['name']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" placeholder="Task title" required>
                    </div>

                    <div class="field form-span-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Task details" required></textarea>
                    </div>

                    <div class="field">
                        <label for="due_date">Due Date</label>
                        <input type="date" name="due_date" id="due_date" required>
                    </div>
                </div>

                <div class="profile-actions-row">
                    <a href="tasks_teacher.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Assign Task &rarr;</button>
                </div>
            </form>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
