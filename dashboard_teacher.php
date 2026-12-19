<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch teacher name securely
$un = $conn->prepare("SELECT name FROM users WHERE id = ?");
$un->bind_param("i", $user_id);
$un->execute();
$un_result = $un->get_result();
$u = ($un_result->num_rows > 0) ? $un_result->fetch_assoc()['name'] : "Teacher";

// Count total tasks assigned by the teacher
$task_query = $conn->prepare("SELECT COUNT(*) AS total_tasks FROM tasks WHERE teacher_id = ?");
$task_query->bind_param("i", $user_id);
$task_query->execute();
$task_result = $task_query->get_result();
$total_tasks = ($task_result->num_rows > 0) ? $task_result->fetch_assoc()['total_tasks'] : 0;

// Count total notes uploaded by the teacher
$note_query = $conn->prepare("SELECT COUNT(*) AS total_notes FROM notes WHERE teacher_id = ?");
$note_query->bind_param("i", $user_id);
$note_query->execute();
$note_result = $note_query->get_result();
$total_notes = ($note_result->num_rows > 0) ? $note_result->fetch_assoc()['total_notes'] : 0;

// Fetch the teacher's group details
$query = $conn->prepare("SELECT id, group_name, group_code FROM `groups` WHERE teacher_id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$group = ($result->num_rows > 0) ? $result->fetch_assoc() : null;

// Count students who joined this teacher's group
$total_students = 0;
if ($group) {
    $student_query = $conn->prepare("SELECT COUNT(*) AS total_students FROM users WHERE role = 'student' AND group_id = ?");
    $student_query->bind_param("i", $group['id']);
    $student_query->execute();
    $student_result = $student_query->get_result();
    $total_students = ($student_result->num_rows > 0)
        ? (int) $student_result->fetch_assoc()['total_students']
        : 0;
    $student_query->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2.1">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="workspace-shell">
        <section class="bento-card workspace-hero">
            <div class="workspace-hero-text">
                <div>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        <span>Teacher Command Hub</span>
                    </span>
                </div>
                <h2>Welcome back, <span class="heading-light"><?= htmlspecialchars($u) ?></span></h2>
                <div class="workspace-hero-meta">
                    <?php if ($group): ?>
                        <span class="badge badge-accent"><?= htmlspecialchars($group['group_name']) ?></span>
                        <span class="badge badge-ice mono">Code: <?= htmlspecialchars($group['group_code']) ?></span>
                    <?php else: ?>
                        <span class="badge-pending">No Group Created</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="workspace-actions">
                <a href="tasks_teacher.php" class="btn">Manage Tasks &rarr;</a>
                <a href="notes_teacher.php" class="btn btn-secondary">Manage Notes</a>
            </div>
        </section>

        <section class="stats-container">
            <article class="bento-card stat-box">
                <div class="stat-top">
                    <h3>Tasks Assigned</h3>
                    <span class="stat-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </span>
                </div>
                <div class="stat-value-row">
                    <span class="stat-value"><?= (int)$total_tasks ?></span>
                    <a href="tasks_teacher.php" class="stat-link">Manage &rarr;</a>
                </div>
            </article>

            <article class="bento-card stat-box stat-sky">
                <div class="stat-top">
                    <h3>Notes Uploaded</h3>
                    <span class="stat-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                    </span>
                </div>
                <div class="stat-value-row">
                    <span class="stat-value"><?= (int)$total_notes ?></span>
                    <a href="notes_teacher.php" class="stat-link">Upload &rarr;</a>
                </div>
            </article>

            <article class="bento-card stat-box stat-emerald">
                <div class="stat-top">
                    <h3>Students Joined</h3>
                    <span class="stat-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                </div>
                <div class="stat-value-row">
                    <span class="stat-value"><?= (int)$total_students ?></span>
                    <span class="stat-link">In cohort</span>
                </div>
            </article>
        </section>

        <section class="bento-two-col">
            <article class="bento-card panel-card">
                <div class="panel-header">
                    <h3>Your Classroom <span class="heading-light">Group</span></h3>
                    <?php if ($group): ?>
                        <span class="badge-completed">Active</span>
                    <?php endif; ?>
                </div>

                <?php if ($group): ?>
                    <div class="group-code-box">
                        <div>
                            <span class="group-code-label">Shareable Join Code</span>
                            <span class="group-code-value"><?= htmlspecialchars($group['group_code']) ?></span>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" data-copy-text="<?= htmlspecialchars($group['group_code']) ?>">
                            Copy Code
                        </button>
                    </div>

                    <div class="group-meta-row">
                        <div class="meta-tile">
                            <span>Group Name</span>
                            <strong><?= htmlspecialchars($group['group_name']) ?></strong>
                        </div>
                        <div class="meta-tile">
                            <span>Enrolled Students</span>
                            <strong><?= (int)$total_students ?> Student<?= $total_students === 1 ? '' : 's' ?></strong>
                        </div>
                    </div>
                <?php else: ?>
                    <p>You haven't created a group yet. Create one to generate a shareable join code for your students.</p>
                    <div>
                        <a href="create_group.php" class="btn">Create Group Now &rarr;</a>
                    </div>
                <?php endif; ?>
            </article>

            <article class="bento-card panel-card">
                <div class="panel-header">
                    <h3>About <span class="heading-light">PrepPanda</span></h3>
                    <span class="badge badge-accent">Educator Tools</span>
                </div>
                <p>Assign structured coursework with due dates, review student PDF submissions directly inside your task queue, and distribute course notes in seconds.</p>
                <div class="workspace-actions" style="margin-top:auto;">
                    <a href="profile.php" class="btn btn-secondary btn-sm">Profile Settings</a>
                    <a href="about.php" class="btn btn-ghost btn-sm">About Platform &rarr;</a>
                </div>
            </article>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
