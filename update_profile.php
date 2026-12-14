<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = (int) $_SESSION['user_id'];
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid name and email.'); window.location='profile.php';</script>";
        exit();
    }

    try {
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $email, $user_id);
        $stmt->execute();
        $_SESSION['name'] = $name;
        echo "<script>alert('Profile updated successfully'); window.location='profile.php';</script>";
    } catch (mysqli_sql_exception $e) {
        $msg = ($e->getCode() === 1062)
            ? 'That email is already in use by another account.'
            : 'Error updating profile.';
        echo "<script>alert(" . json_encode($msg) . "); window.location='profile.php';</script>";
    }
    exit();
}
?>
