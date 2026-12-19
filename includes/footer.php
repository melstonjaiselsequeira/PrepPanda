<?php
$footerLoggedIn = !empty($_SESSION['user_id']);
$footerRole = $_SESSION['role'] ?? '';
$footerDash = ($footerRole === 'teacher') ? 'dashboard_teacher.php' : 'dashboard_student.php';
?>
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?= $footerLoggedIn ? $footerDash : 'index.php' ?>" class="brand-link">
                    <span class="brand-logo-wrap">
                        <img src="assets/images/Logo.png" alt="PrepPanda Logo">
                    </span>
                    <span class="brand-name">Prep<span>Panda</span></span>
                </a>
                <p>Your smart study companion for collaborative task tracking, shared notes, and structured weekly timetables.</p>
            </div>

            <div class="footer-col">
                <h4>Workspace</h4>
                <ul class="footer-links">
                    <?php if ($footerLoggedIn): ?>
                        <li><a href="<?= $footerDash ?>">Dashboard</a></li>
                        <li><a href="<?= ($footerRole === 'teacher') ? 'tasks_teacher.php' : 'tasks_student.php' ?>">Tasks</a></li>
                        <li><a href="<?= ($footerRole === 'teacher') ? 'notes_teacher.php' : 'notes_student.php' ?>">Notes</a></li>
                        <?php if ($footerRole === 'student'): ?>
                            <li><a href="timetable.php">Timetable</a></li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li><a href="index.php#features">Features</a></li>
                        <li><a href="signup.php">Student Workspace</a></li>
                        <li><a href="signup.php">Teacher Hub</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Platform</h4>
                <ul class="footer-links">
                    <li><a href="about.php">About PrepPanda</a></li>
                    <li><a href="login.php">Sign In</a></li>
                    <li><a href="signup.php">Create Account</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Account</h4>
                <ul class="footer-links">
                    <?php if ($footerLoggedIn): ?>
                        <li><a href="profile.php">Profile Settings</a></li>
                        <li><a href="logout.php">Sign Out</a></li>
                    <?php else: ?>
                        <li><a href="signup.php">Join a Study Group</a></li>
                        <li><a href="login.php">Access Dashboard</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> PrepPanda. All rights reserved.</span>
            <div class="footer-bottom-meta">
                <span class="badge badge-accent">Smart Study Companion</span>
            </div>
        </div>
    </div>
</footer>
<script defer src="assets/js/app.js?v=2.0"></script>
