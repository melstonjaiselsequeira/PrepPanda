<?php
session_start();
include 'includes/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first!'); window.location='login.php';</script>";
    exit;
}

$student_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';
$dashboardHref = ($role === 'teacher') ? 'dashboard_teacher.php' : 'dashboard_student.php';

// Fetch user data
$sql = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$initial = strtoupper(substr(trim($user['name'] ?? 'U'), 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2.1">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="workspace-shell">
        <div class="page-head">
            <div>
                <span class="eyebrow-pill">
                    <span class="eyebrow-dot" aria-hidden="true"></span>
                    <span>Account Settings</span>
                </span>
                <h2>Your <span class="heading-light">Profile</span></h2>
            </div>
            <a href="<?= $dashboardHref ?>" class="btn btn-secondary btn-sm">&larr; Back to Dashboard</a>
        </div>

        <section class="profile-grid">
            <aside class="bento-card profile-identity-card">
                <div class="profile-avatar-lg"><?= htmlspecialchars($initial) ?></div>
                <div>
                    <h3 style="font-size:1.3rem;margin-bottom:4px;"><?= htmlspecialchars($user['name'] ?? '') ?></h3>
                    <p style="font-size:0.88rem;"><?= htmlspecialchars($user['email'] ?? '') ?></p>
                </div>
                <span class="badge badge-accent" style="text-transform:uppercase;letter-spacing:0.08em;"><?= htmlspecialchars($role) ?></span>
                <div style="width:100%;padding-top:12px;border-top:1px solid var(--border);">
                    <a href="logout.php" class="btn btn-danger btn-sm" style="width:100%;">Sign Out</a>
                </div>
            </aside>

            <article class="bento-card panel-card">
                <div class="panel-header">
                    <h3>Personal <span class="heading-light">Information</span></h3>
                </div>

                <form action="update_profile.php" method="POST">
                    <div class="field">
                        <label for="profile_name">Full Name</label>
                        <input type="text" id="profile_name" name="name" value="<?= htmlspecialchars($user['name'] ?? ''); ?>" required>
                    </div>

                    <div class="field">
                        <label for="profile_email">Email Address</label>
                        <input type="email" id="profile_email" name="email" value="<?= htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>

                    <div class="profile-actions-row">
                        <a href="<?= $dashboardHref ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn">Save Changes &rarr;</button>
                    </div>
                </form>
            </article>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
