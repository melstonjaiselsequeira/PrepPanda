<?php
session_start();
include 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
        header("Location: login.php");
        exit();
    }

    $teacher_id = (int)$_SESSION['user_id'];
    $submission_id = (int)($_POST['submission_id'] ?? 0); // Get submission ID from form
    $feedback = trim($_POST['feedback'] ?? '');

    // Ensure task submission exists and belongs to a task owned by this teacher
    $check_stmt = $conn->prepare("
        SELECT ts.id
        FROM task_submissions ts
        JOIN tasks t ON ts.task_id = t.id
        WHERE ts.id = ? AND t.teacher_id = ?
    ");
    $check_stmt->bind_param("ii", $submission_id, $teacher_id);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        // Update feedback for the existing submission
        $stmt = $conn->prepare("UPDATE task_submissions SET feedback=? WHERE id=?");
        $stmt->bind_param("si", $feedback, $submission_id);

        if ($stmt->execute()) {
            header("Location: tasks_teacher.php?success=Feedback submitted.");
            exit();
        } else {
            header("Location: tasks_teacher.php?error=Failed to submit feedback.");
            exit();
        }
    } else {
        // If no submission exists or unauthorized, prevent feedback submission
        header("Location: tasks_teacher.php?error=Submission not found or unauthorized.");
        exit();
    }

    $check_stmt->close();
    $stmt->close();
    $conn->close();
}
?>
