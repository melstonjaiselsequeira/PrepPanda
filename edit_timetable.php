<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = (int)$_SESSION['user_id'];
$entry = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $day = trim($_POST['day'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';

    $valid_days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    if (!in_array($day, $valid_days, true) || $subject === '' || $end_time <= $start_time) {
        header("Location: timetable.php?error=Invalid timetable details.");
        exit();
    }

    $query = "UPDATE timetable SET day=?, subject=?, start_time=?, end_time=? WHERE id=? AND student_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssii", $day, $subject, $start_time, $end_time, $id, $student_id);

    if ($stmt->execute()) {
        header("Location: timetable.php?success=Schedule updated.");
        exit();
    } else {
        echo "Error updating timetable.";
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "SELECT * FROM timetable WHERE id = ? AND student_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $id, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $entry = $result->fetch_assoc();
}

if (!$entry) {
    header("Location: timetable.php?error=Timetable entry not found.");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Timetable &mdash; PrepPanda</title>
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
                        <span>Schedule Editor</span>
                    </span>
                    <h2>Edit <span class="heading-light">Timetable Slot</span></h2>
                </div>
                <a href="timetable.php" class="btn btn-secondary btn-sm">&larr; Back to Timetable</a>
            </div>

            <form action="edit_timetable.php" method="POST">
                <input type="hidden" name="id" value="<?= (int)$entry['id'] ?>">

                <div class="form-grid-2">
                    <div class="field">
                        <label for="day">Day</label>
                        <select id="day" name="day" required>
                            <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                                <option value="<?= $d ?>" <?= ($entry['day'] === $d) ? 'selected' : '' ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($entry['subject']) ?>" required>
                    </div>

                    <div class="field">
                        <label for="start_time">Start Time</label>
                        <input type="time" id="start_time" name="start_time" value="<?= htmlspecialchars($entry['start_time']) ?>" required>
                    </div>

                    <div class="field">
                        <label for="end_time">End Time</label>
                        <input type="time" id="end_time" name="end_time" value="<?= htmlspecialchars($entry['end_time']) ?>" required>
                    </div>
                </div>

                <div class="profile-actions-row">
                    <a href="timetable.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Update Slot &rarr;</button>
                </div>
            </form>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
