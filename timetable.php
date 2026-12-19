<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch timetable entries
$query = "SELECT * FROM timetable WHERE student_id = ? ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Timetable &mdash; PrepPanda</title>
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
                        <span>Weekly Planner</span>
                    </span>
                    <h2>My Study <span class="heading-light">Timetable</span></h2>
                </div>
                <span class="badge badge-accent"><?= (int)$result->num_rows ?> Sessions</span>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <form action="add_timetable.php" method="POST">
                <input type="hidden" name="student_id" value="<?= (int)$student_id ?>">
                <div class="form-grid-4">
                    <div class="field">
                        <label for="day">Day</label>
                        <select id="day" name="day" required>
                            <option value="">Select Day</option>
                            <option>Monday</option>
                            <option>Tuesday</option>
                            <option>Wednesday</option>
                            <option>Thursday</option>
                            <option>Friday</option>
                            <option>Saturday</option>
                            <option>Sunday</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="e.g. Linear Algebra" required>
                    </div>

                    <div class="field">
                        <label for="start_time">Start Time</label>
                        <input type="time" id="start_time" name="start_time" required>
                    </div>

                    <div class="field">
                        <label for="end_time">End Time</label>
                        <input type="time" id="end_time" name="end_time" required>
                    </div>

                    <button type="submit" class="btn">Add Slot</button>
                </div>
            </form>
        </section>

        <section class="bento-card panel-card">
            <div class="panel-header">
                <h3>Scheduled <span class="heading-light">Sessions</span></h3>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Subject</th>
                                <th>Time Window</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><span class="day-badge"><?= htmlspecialchars($row['day']) ?></span></td>
                                <td><strong style="color:var(--ink);"><?= htmlspecialchars($row['subject']) ?></strong></td>
                                <td>
                                    <span class="time-pill">
                                        <?= htmlspecialchars($row['start_time']) ?> &ndash; <?= htmlspecialchars($row['end_time']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="edit_timetable.php?id=<?= (int)$row['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <a href="delete_timetable.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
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
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <h3>No timetable entries yet</h3>
                    <p>Add your first study block or class session above to build your weekly schedule.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
