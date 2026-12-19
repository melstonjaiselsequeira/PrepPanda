<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch student's group ID
$group_query = $conn->prepare("SELECT group_id FROM users WHERE id = ?");
$group_query->bind_param("i", $student_id);
$group_query->execute();
$group_result = $group_query->get_result();
$group_id = ($group_result->num_rows > 0) ? $group_result->fetch_assoc()['group_id'] : null;

// Fetch assigned tasks along with feedback
$tasks = [];
if ($group_id) {
    $task_query = $conn->prepare("
        SELECT t.id, t.title, t.subject, t.description, t.due_date, 
               ts.file_path AS submitted_file, ts.feedback
        FROM tasks t
        LEFT JOIN task_submissions ts ON t.id = ts.task_id AND ts.student_id = ?
        WHERE t.group_id = ?");
    $task_query->bind_param("ii", $student_id, $group_id);
    $task_query->execute();
    $task_result = $task_query->get_result();

    while ($task = $task_result->fetch_assoc()) {
        $tasks[] = $task;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks &mdash; PrepPanda</title>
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
                        <span>Coursework Queue</span>
                    </span>
                    <h2>My Assigned <span class="heading-light">Tasks</span></h2>
                </div>
                <span class="badge badge-accent"><?= count($tasks) ?> Total</span>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <?php if (!empty($tasks)): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Subject</th>
                            <th>Due Date</th>
                            <th>Submission</th>
                            <th>Feedback</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td>
                                <strong style="color:var(--ink);display:block;margin-bottom:3px;"><?= htmlspecialchars($task['title']) ?></strong>
                                <span style="font-size:0.84rem;color:var(--muted);"><?= htmlspecialchars($task['description'] ?? '') ?></span>
                            </td>
                            <td>
                                <?php if (!empty($task['subject'])): ?>
                                    <span class="badge badge-accent"><?= htmlspecialchars($task['subject']) ?></span>
                                <?php else: ?>
                                    <span style="color:var(--muted-dim);">&mdash;</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="time-pill"><?= htmlspecialchars($task['due_date'] ?? '') ?></span>
                            </td>
                            <td>
                                <?php if ($task['submitted_file']): ?>
                                    <a href="<?= htmlspecialchars($task['submitted_file']) ?>" target="_blank" class="file-link">View PDF &nearr;</a>
                                <?php else: ?>
                                    <span class="pending">Not Submitted</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($task['feedback'])): ?>
                                    <span class="feedback"><?= htmlspecialchars($task['feedback']) ?></span>
                                <?php else: ?>
                                    <span class="pending">Awaiting feedback</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!$task['submitted_file']): ?>
                                    <form action="upload_task.php" method="POST" enctype="multipart/form-data" class="inline-upload-form" onsubmit="return validateForm(this)">
                                        <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
                                        <input type="file" name="task_file" accept="application/pdf" required>
                                        <button type="submit" class="btn btn-sm">Upload</button>
                                    </form>
                                <?php else: ?>
                                    <span class="completed">Submitted</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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
                    <p>When your teacher publishes assignments for your group, they will appear right here.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        function validateForm(form) {
            var fileInput = form.querySelector('input[type="file"]');
            var filePath = fileInput ? fileInput.value : '';
            var allowedExtensions = /(\.pdf)$/i;

            if (!fileInput || fileInput.files.length === 0) {
                alert("Please upload a PDF file before submitting.");
                return false;
            }

            if (!allowedExtensions.test(filePath)) {
                alert("Invalid file type! Please upload a PDF file.");
                fileInput.value = "";
                return false;
            }

            return true;
        }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
