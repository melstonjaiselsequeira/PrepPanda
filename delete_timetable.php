<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $student_id = (int)$_SESSION['user_id'];

    $query = "DELETE FROM timetable WHERE id = ? AND student_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $id, $student_id);

    if ($stmt->execute()) {
        header("Location: timetable.php?success=Schedule deleted.");
        exit();
    } else {
        echo "Error deleting entry.";
    }
}
?>
