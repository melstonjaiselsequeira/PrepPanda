<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch student's group ID
$group_query = $conn->prepare("SELECT group_id FROM users WHERE id = ?");
$group_query->bind_param("i", $user_id);
$group_query->execute();
$group_result = $group_query->get_result();
$group = ($group_result->num_rows > 0) ? $group_result->fetch_assoc()['group_id'] : null;

// Fetch notes uploaded by teachers in the same group
if ($group) {
    $query = $conn->prepare("SELECT title, file_path, uploaded_at FROM notes WHERE group_id = ? ORDER BY uploaded_at DESC");
    $query->bind_param("i", $group);
    $query->execute();
    $result = $query->get_result();
} else {
    $result = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Library &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2.1">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="workspace-shell">
        <section class="bento-card panel-card">
            <div class="page-head">
                <div>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        <span>Study Library</span>
                    </span>
                    <h2>Available <span class="heading-light">Notes</span></h2>
                </div>
                <span class="badge badge-accent"><?= ($result) ? (int)$result->num_rows : 0 ?> Files</span>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Uploaded At</th>
                                <th>Resource</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()) : ?>
                            <tr>
                                <td><strong style="color:var(--ink);"><?= htmlspecialchars($row['title']); ?></strong></td>
                                <td><span class="time-pill"><?= date("d M Y, h:i A", strtotime($row['uploaded_at'])); ?></span></td>
                                <td>
                                    <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" download class="btn btn-secondary btn-sm">Download PDF &darr;</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <h3>No notes available yet</h3>
                    <p>Study materials uploaded by your group's teacher will appear here for download.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
