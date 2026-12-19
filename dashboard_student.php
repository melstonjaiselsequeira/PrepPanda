<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch student name
$un = $conn->prepare("SELECT name FROM users WHERE id = ?");
$un->bind_param("i", $user_id);
$un->execute();
$un_result = $un->get_result();
$u = ($un_result->num_rows > 0) ? $un_result->fetch_assoc()['name'] : "Student";

// Get the group ID of the student
$gi = $conn->prepare("SELECT group_id FROM users WHERE id = ?");
$gi->bind_param("i", $user_id);
$gi->execute();
$gi_result = $gi->get_result();
$group_id = ($gi_result->num_rows > 0) ? $gi_result->fetch_assoc()['group_id'] : null;

// If student has a group, fetch details
if ($group_id) {
    $task_query = $conn->prepare("SELECT COUNT(*) AS total_tasks FROM tasks WHERE group_id = ?");
    $task_query->bind_param("i", $group_id);
    $task_query->execute();
    $task_result = $task_query->get_result();
    $total_tasks = ($task_result->num_rows > 0) ? $task_result->fetch_assoc()['total_tasks'] : 0;

    $note_query = $conn->prepare("SELECT COUNT(*) AS total_notes FROM notes WHERE group_id = ?");
    $note_query->bind_param("i", $group_id);
    $note_query->execute();
    $note_result = $note_query->get_result();
    $total_notes = ($note_result->num_rows > 0) ? $note_result->fetch_assoc()['total_notes'] : 0;

    $group_query = $conn->prepare("SELECT group_name FROM `groups` WHERE id = ?");
    $group_query->bind_param("i", $group_id);
    $group_query->execute();
    $group_result = $group_query->get_result();
    $group_name = ($group_result->num_rows > 0) ? $group_result->fetch_assoc()['group_name'] : "Not Joined";
} else {
    $group_name = "Not Joined";
    $total_tasks = 0;
    $total_notes = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2.1">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="workspace-shell">
        <section class="bento-card workspace-hero">
            <div class="workspace-hero-text">
                <div>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        <span>Student Workspace</span>
                    </span>
                </div>
                <h2>Welcome back, <span class="heading-light"><?= htmlspecialchars($u) ?></span></h2>
                <div class="workspace-hero-meta">
                    <span class="badge <?= $group_id ? 'badge-accent' : 'badge-pending' ?>">
                        Group: <?= htmlspecialchars($group_name) ?>
                    </span>
                </div>
            </div>

            <div class="workspace-actions">
                <a href="tasks_student.php" class="btn">View Tasks &rarr;</a>
                <a href="notes_student.php" class="btn btn-secondary">Notes Library</a>
                <a href="timetable.php" class="btn btn-secondary">Timetable</a>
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
                    <a href="tasks_student.php" class="stat-link">Open tasks &rarr;</a>
                </div>
            </article>

            <article class="bento-card stat-box stat-sky">
                <div class="stat-top">
                    <h3>Notes Available</h3>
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
                    <a href="notes_student.php" class="stat-link">Browse notes &rarr;</a>
                </div>
            </article>

            <article class="bento-card stat-box stat-emerald">
                <div class="stat-top">
                    <h3>Weekly Schedule</h3>
                    <span class="stat-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </span>
                </div>
                <div class="stat-value-row">
                    <span class="stat-value" style="font-size:1.55rem;">7 Days</span>
                    <a href="timetable.php" class="stat-link">Plan week &rarr;</a>
                </div>
            </article>
        </section>

        <section class="bento-two-col">
            <article class="bento-card panel-card">
                <div class="panel-header">
                    <h3>Study Group <span class="heading-light">Membership</span></h3>
                    <?php if ($group_id): ?>
                        <span class="badge-completed">Active Member</span>
                    <?php else: ?>
                        <span class="badge-pending">Not Joined</span>
                    <?php endif; ?>
                </div>

                <?php if ($group_id): ?>
                    <div class="group-meta-row">
                        <div class="meta-tile">
                            <span>Current Group</span>
                            <strong><?= htmlspecialchars($group_name) ?></strong>
                        </div>
                        <div class="meta-tile">
                            <span>Resources Synced</span>
                            <strong><?= (int)$total_tasks ?> Tasks &middot; <?= (int)$total_notes ?> Notes</strong>
                        </div>
                    </div>
                    <div class="profile-actions-row">
                        <p style="font-size:0.86rem;">Leaving removes access to this group's tasks and shared notes.</p>
                        <button type="button" class="leave-group-btn" onclick="leaveGroup()">Leave Group</button>
                    </div>
                <?php else: ?>
                    <p>You haven't joined a study group yet. Ask your teacher for their 6-character join code to unlock assignments and study notes.</p>
                    <div>
                        <button type="button" class="btn" onclick="$('#groupModal').css('display','flex').hide().fadeIn(180);">Enter Join Code &rarr;</button>
                    </div>
                <?php endif; ?>
            </article>

            <article class="bento-card panel-card">
                <div class="panel-header">
                    <h3>About <span class="heading-light">PrepPanda</span></h3>
                    <span class="badge badge-accent">Workspace</span>
                </div>
                <p>PrepPanda keeps your assignments, teacher feedback, shared lecture PDFs, and weekly study blocks organized in one distraction-free layer.</p>
                <div class="workspace-actions" style="margin-top:auto;">
                    <a href="profile.php" class="btn btn-secondary btn-sm">Profile Settings</a>
                    <a href="about.php" class="btn btn-ghost btn-sm">Learn More &rarr;</a>
                </div>
            </article>
        </section>
    </main>

    <?php if (!$group_id): ?>
    <div id="groupModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="joinModalTitle">
        <div class="modal-content">
            <span class="eyebrow-pill" style="margin-bottom:14px;">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                <span>Classroom Access</span>
            </span>
            <h3 id="joinModalTitle">Join a Study Group</h3>
            <p>Enter the join code provided by your teacher to connect your account.</p>
            <input type="text" id="group_code_input" placeholder="E.G. A1B2C3" autocomplete="off">
            <button type="button" class="btn" onclick="joinGroup()">Join Group &rarr;</button>
        </div>
    </div>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            <?php if (!$group_id): ?>
                $("#groupModal").css("display", "flex").hide().fadeIn(180);
            <?php endif; ?>
        });

        function leaveGroup() {
            if (!confirm("Are you sure you want to leave this group? You may lose access to its group-based tasks and notes.")) return;
            const button = document.querySelector('.leave-group-btn');
            if (button) { button.disabled = true; button.textContent = 'Leaving...'; }
            $.ajax({
                url: "leave_group.php",
                method: "POST",
                dataType: "json",
                cache: false,
                success: function(response) {
                    alert(response.message || 'Request completed.');
                    if (response.status === "success") {
                        window.location.replace("dashboard_student.php");
                    } else if (button) { button.disabled = false; button.textContent = 'Leave Group'; }
                },
                error: function(xhr) {
                    let message = 'Unable to leave the group. Please check your connection and try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) message = xhr.responseJSON.message;
                    alert(message);
                    if (button) { button.disabled = false; button.textContent = 'Leave Group'; }
                    console.error('Leave group request failed:', xhr.status, xhr.responseText);
                }
            });
        }

        function joinGroup() {
            var groupCode = $("#group_code_input").val().trim();
            if (groupCode === "") {
                alert("Please enter a valid Group Join Code.");
                return;
            }

            $.ajax({
                url: "join_group.php",
                type: "POST",
                data: { group_code: groupCode },
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        alert(response.message);
                        window.location.href = "dashboard_student.php";
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert("An error occurred. Please try again.");
                }
            });
        }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
