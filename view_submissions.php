<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$task_id = $_GET['task_id'] ?? 0;

// Get teacher's group ID
$group_query = $conn->prepare("SELECT id FROM `groups` WHERE teacher_id = ?");
$group_query->bind_param("i", $teacher_id);
$group_query->execute();
$group_result = $group_query->get_result();
$group_id = ($group_result->num_rows > 0) ? $group_result->fetch_assoc()['id'] : null;

// Fetch submissions for the given task
if ($group_id) {
    $submissions_query = $conn->prepare("
        SELECT ts.id, ts.file_path, ts.submitted_at, u.name AS student_name, t.title AS task_title, ts.feedback
        FROM task_submissions ts
        JOIN users u ON ts.student_id = u.id
        JOIN tasks t ON ts.task_id = t.id
        WHERE t.id = ? AND t.group_id = ?
        ORDER BY ts.submitted_at DESC");
    $submissions_query->bind_param("ii", $task_id, $group_id);
    $submissions_query->execute();
    $submissions_result = $submissions_query->get_result();
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'], $_POST['feedback'])) {
    $submission_id = (int)$_POST['submission_id'];
    $feedback = trim($_POST['feedback']);

    $feedback_query = $conn->prepare("
        UPDATE task_submissions ts
        JOIN tasks t ON ts.task_id = t.id
        SET ts.feedback = ?
        WHERE ts.id = ? AND t.teacher_id = ?
    ");
    $feedback_query->bind_param("sii", $feedback, $submission_id, $teacher_id);

    if ($feedback_query->execute() && $feedback_query->affected_rows >= 0) {
        header("Location: view_submissions.php?task_id=" . (int)$task_id . "&success=Feedback submitted.");
        exit();
    } else {
        header("Location: view_submissions.php?task_id=" . (int)$task_id . "&error=Failed to submit feedback.");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Submissions &mdash; PrepPanda</title>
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
                        <span>Review Queue</span>
                    </span>
                    <h2>Task <span class="heading-light">Submissions</span></h2>
                </div>
                <a href="tasks_teacher.php" class="btn btn-secondary btn-sm">&larr; Back to Tasks</a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <?php if ($group_id && $submissions_result->num_rows > 0): ?>
                <div class="submission-stack">
                    <?php while ($submission = $submissions_result->fetch_assoc()): ?>
                        <article class="submission-item">
                            <div class="submission-item-head">
                                <div>
                                    <strong><?= htmlspecialchars($submission['student_name']) ?></strong>
                                    <span style="color:var(--muted);"> &middot; <?= htmlspecialchars($submission['task_title']) ?></span>
                                </div>
                                <div class="action-group">
                                    <span class="time-pill"><?= htmlspecialchars($submission['submitted_at']) ?></span>
                                    <a href="<?= htmlspecialchars($submission['file_path']) ?>" target="_blank" class="file-link">View File &nearr;</a>
                                </div>
                            </div>

                            <form action="view_submissions.php?task_id=<?= (int)$task_id ?>" method="POST" class="submission-feedback-form">
                                <input type="hidden" name="submission_id" value="<?= (int)$submission['id'] ?>">
                                <textarea name="feedback" placeholder="Enter feedback for this submission..." required><?= htmlspecialchars($submission['feedback'] ?? '') ?></textarea>
                                <div>
                                    <button type="submit" class="btn btn-sm">Submit Feedback &rarr;</button>
                                </div>
                            </form>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <h3>No submissions yet</h3>
                    <p>Student uploads for this assignment will appear here once submitted.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
