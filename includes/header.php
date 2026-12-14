<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentScript = basename($_SERVER['PHP_SELF'] ?? '');
if (!empty($_SESSION['user_id']) && !in_array($currentScript, ['login.php', 'signup.php'], true)):
    $role = $_SESSION['role'] ?? '';
    $dashboardHref = ($role === 'teacher') ? 'dashboard_teacher.php' : 'dashboard_student.php';
?>
<header>
    <div class="logo">
        <img src="assets/images/Logo.png" alt="PrepPanda Logo">
        <h1>PrepPanda</h1>
    </div>
    <nav>
        <a href="<?= $dashboardHref ?>">Dashboard</a>
        <?php if ($role === 'teacher'): ?>
            <a href="tasks_teacher.php">Tasks</a>
            <a href="notes_teacher.php">Notes</a>
        <?php elseif ($role === 'student'): ?>
            <a href="tasks_student.php">Tasks</a>
            <a href="notes_student.php">Notes</a>
            <a href="timetable.php">Timetable</a>
        <?php endif; ?>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="btn">Logout</a>
    </nav>
</header>
<?php endif; ?>
