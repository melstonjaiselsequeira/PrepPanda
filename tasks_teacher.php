<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];

// Get teacher's group ID
$query = "SELECT id FROM `groups` WHERE teacher_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$group = $result->fetch_assoc();
$group_id = $group['id'] ?? null;

if (!$group_id) {
    die("No group found for this teacher.");
}

// Fetch only unique tasks assigned by the teacher
$tasks_stmt = $conn->prepare("
    SELECT id, title, subject, due_date, description
    FROM tasks
    WHERE group_id = ? AND teacher_id = ?
    ORDER BY due_date DESC
");
$tasks_stmt->bind_param("ii", $group_id, $teacher_id);
$tasks_stmt->execute();
$tasks_result = $tasks_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tasks &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2.1">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="workspace-shell">
        <section class="bento-card panel-card">
            <div class="page-head">
                <div>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        <span>Teacher Tasks</span>
                    </span>
                    <h2>Assign New <span class="heading-light">Task</span></h2>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <form action="process_task.php" method="POST">
                <input type="hidden" name="group_id" value="<?= (int)$group_id ?>">

                <div class="form-grid-2">
                    <div class="field">
                        <label for="task_title">Title</label>
                        <input type="text" id="task_title" name="title" placeholder="e.g. Data Structures Lab 3" required>
                    </div>

                    <div class="field">
                        <label for="task_subject">Subject</label>
                        <input type="text" id="task_subject" name="subject" placeholder="e.g. Computer Science" required>
                    </div>

                    <div class="field form-span-2">
                        <label for="task_desc">Description</label>
                        <textarea id="task_desc" name="description" placeholder="Outline requirements, format expectations, and grading criteria..." required></textarea>
                    </div>

                    <div class="field">
                        <label for="due_date">Due Date</label>
                        <input type="date" name="due_date" id="due_date" min="" required onfocus="this.min=new Date().toISOString().split('T')[0]">
                    </div>

                    <div class="field" style="align-self:end;">
                        <button type="submit" class="btn">Assign Task &rarr;</button>
                    </div>
                </div>
            </form>
        </section>

        <section class="bento-card panel-card">
            <div class="panel-header">
                <h3>Assigned <span class="heading-light">Tasks &amp; Submissions</span></h3>
                <span class="badge badge-accent"><?= (int)$tasks_result->num_rows ?> Published</span>
            </div>

            <?php if ($tasks_result->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Subject</th>
                            <th>Due Date</th>
                            <th>Submissions &amp; Feedback</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($task = $tasks_result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong style="color:var(--ink);display:block;margin-bottom:3px;"><?= htmlspecialchars($task['title']) ?></strong>
                                <span style="font-size:0.84rem;color:var(--muted);"><?= htmlspecialchars($task['description'] ?? '') ?></span>
                            </td>
                            <td>
                                <span class="badge badge-accent"><?= htmlspecialchars($task['subject']) ?></span>
                            </td>
                            <td>
                                <span class="time-pill"><?= htmlspecialchars($task['due_date']) ?></span>
                            </td>
                            <td>
                                <div class="submission-stack">
                                <?php
                                $submission_stmt = $conn->prepare("
                                    SELECT ts.id AS submission_id, ts.file_path, ts.status, ts.feedback, 
                                           u.name AS student_name, ts.student_id
                                    FROM task_submissions ts
                                    JOIN users u ON ts.student_id = u.id
                                    WHERE ts.task_id = ?
                                ");
                                $submission_stmt->bind_param("i", $task['id']);
                                $submission_stmt->execute();
                                $submissions_result = $submission_stmt->get_result();

                                if ($submissions_result->num_rows > 0):
                                    while ($submission = $submissions_result->fetch_assoc()):
                                ?>
                                    <div class="submission-item">
                                        <div class="submission-item-head">
                                            <strong><?= htmlspecialchars($submission['student_name']) ?></strong>
                                            <div class="action-group">
                                                <?php if (!empty($submission['file_path'])): ?>
                                                    <a href="<?= htmlspecialchars($submission['file_path']) ?>" target="_blank" class="file-link">View File &nearr;</a>
                                                <?php else: ?>
                                                    <span class="pending">Not Uploaded</span>
                                                <?php endif; ?>
                                                <?= ($submission['status'] === 'completed') ? '<span class="completed">Completed</span>' : '<span class="pending">Pending</span>' ?>
                                            </div>
                                        </div>

                                        <form action="give_feedback.php" method="POST" class="submission-feedback-form">
                                            <input type="hidden" name="submission_id" value="<?= (int)$submission['submission_id'] ?>">
                                            <input type="hidden" name="student_id" value="<?= (int)$submission['student_id'] ?>">
                                            <textarea name="feedback" placeholder="Enter feedback for this student..."><?= htmlspecialchars($submission['feedback'] ?? '') ?></textarea>
                                            <div>
                                                <button type="submit" class="btn btn-secondary btn-sm">Save Feedback</button>
                                            </div>
                                        </form>
                                    </div>
                                <?php endwhile; else: ?>
                                    <span class="pending">No Submissions Yet</span>
                                <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="edit_task.php?task_id=<?= (int)$task['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="delete_task.php" method="POST">
                                        <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this task?');">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <h3>No tasks assigned yet</h3>
                    <p>Use the form above to publish your first assignment to your group.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
