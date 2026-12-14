<?php
session_start();
include 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $raw_password = $_POST["password"] ?? '';
    $role = $_POST["role"] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($raw_password) < 8 || !in_array($role, ['student', 'teacher'], true)) {
        echo "<script>alert('Please fill out all fields validly (password must be at least 8 characters).'); window.location.href='signup.php';</script>";
        exit();
    }

    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email already in use!'); window.location.href='signup.php';</script>";
        //header("Location: signup.php?error=Email already in use.");
        exit();
    }

    // Insert new user
    $insert_query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        $_SESSION["user_id"] = $stmt->insert_id;
        $_SESSION["role"] = $role;
        $_SESSION["name"] = $name;
        $user_id=$_SESSION["user_id"];
        if ($role == "teacher") {
            $group_name = $name . "'s Group"; // Default group name
            $code_check = $conn->prepare("SELECT id FROM `groups` WHERE group_code = ? LIMIT 1");
            do {
                $group_code = strtoupper(bin2hex(random_bytes(3)));
                $code_check->bind_param("s", $group_code);
                $code_check->execute();
                $code_check->store_result();
            } while ($code_check->num_rows > 0);
            $code_check->close();

            $stmt = $conn->prepare("INSERT INTO `groups` (teacher_id, group_code, group_name) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $group_code, $group_name);
            $stmt->execute();

            header("Location: dashboard_teacher.php");
            exit();
        } else {
            header("Location: dashboard_student.php");
            exit();
        }
    } else {
        echo "Signup failed. Please try again.";
    }
   
    
}
?>
