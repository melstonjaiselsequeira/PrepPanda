<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_id = (int)$_SESSION['user_id'];
    $task_id = (int)($_POST["task_id"] ?? 0);
    $feedback = trim($_POST["feedback"] ?? '');

    $query = "UPDATE tasks SET feedback = ? WHERE id = ? AND teacher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sii", $feedback, $task_id, $teacher_id);

    if ($stmt->execute()) {
        header("Location: tasks_teacher.php?success=Feedback submitted.");
        exit();
    } else {
        echo "Failed to submit feedback.";
    }
}
?>
