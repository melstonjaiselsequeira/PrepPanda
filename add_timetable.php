<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = (int)$_SESSION['user_id'];
    $day = trim($_POST['day'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';

    $valid_days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    if (!in_array($day, $valid_days, true) || $subject === '' || $start_time === '' || $end_time === '') {
        header("Location: timetable.php?error=All fields are required.");
        exit();
    }

    if ($end_time <= $start_time) {
        header("Location: timetable.php?error=End time must be after start time.");
        exit();
    }

    $query = "INSERT INTO timetable (student_id, day, subject, start_time, end_time) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issss", $student_id, $day, $subject, $start_time, $end_time);

    if ($stmt->execute()) {
        header("Location: timetable.php?success=Schedule added.");
        exit();
    } else {
        echo "Error adding timetable.";
    }
}
?>
