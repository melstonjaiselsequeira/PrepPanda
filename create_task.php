<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teacher_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $subject = trim($_POST['subject']);
    $due_date = $_POST['due_date'];

    if (empty($title) || empty($description) || empty($subject) || empty($due_date)) {
        header("Location: create_task.php?error=All fields are required.");
        exit();
    }

    $group_query = $conn->prepare("SELECT id FROM `groups` WHERE teacher_id = ?");
    $group_query->bind_param("i", $teacher_id);
    $group_query->execute();
    $group_result = $group_query->get_result();

    if ($group_result->num_rows === 0) {
        header("Location: tasks_teacher.php?error=Group not found.");
        exit();
    }

    $group_id = $group_result->fetch_assoc()['id'];

    $stmt = $conn->prepare("INSERT INTO tasks (title, description, subject, due_date, group_id, teacher_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssii", $title, $description, $subject, $due_date, $group_id, $teacher_id);

    if ($stmt->execute()) {
        header("Location: tasks_teacher.php?success=Task created successfully.");
    } else {
        header("Location: tasks_teacher.php?error=Failed to create task.");
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task &mdash; PrepPanda</title>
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
                        <span>New Assignment</span>
                    </span>
                    <h2>Create <span class="heading-light">Task</span></h2>
                </div>
                <a href="tasks_teacher.php" class="btn btn-secondary btn-sm">&larr; Back to Tasks</a>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <form action="create_task.php" method="POST">
                <div class="form-grid-2">
                    <div class="field">
                        <label for="title">Task Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter task title" required>
                    </div>

                    <div class="field">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Enter subject name" required>
                    </div>

                    <div class="field form-span-2">
                        <label for="description">Task Description</label>
                        <textarea id="description" name="description" placeholder="Enter task description" required></textarea>
                    </div>

                    <div class="field">
                        <label for="due_date">Due Date</label>
                        <input type="date" id="due_date" name="due_date" required>
                    </div>
                </div>

                <div class="profile-actions-row">
                    <a href="tasks_teacher.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Create Task &rarr;</button>
                </div>
            </form>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
