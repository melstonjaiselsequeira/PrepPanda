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
    <title>Edit Timetable</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="dashboard">
        <h2>Edit Timetable</h2>
        <form action="edit_timetable.php" method="POST">
            <input type="hidden" name="id" value="<?= (int)$entry['id'] ?>">
            <select name="day" required>
                <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                    <option value="<?= $d ?>" <?= ($entry['day'] === $d) ? 'selected' : '' ?>><?= $d ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="subject" value="<?= htmlspecialchars($entry['subject']) ?>" required>
            <input type="time" name="start_time" value="<?= htmlspecialchars($entry['start_time']) ?>" required>
            <input type="time" name="end_time" value="<?= htmlspecialchars($entry['end_time']) ?>" required>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
