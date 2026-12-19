<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION["user_id"];

// Fetch teacher's group ID
$group_query = $conn->prepare("SELECT id FROM `groups` WHERE teacher_id = ?");
$group_query->bind_param("i", $teacher_id);
$group_query->execute();
$group_result = $group_query->get_result();
$group = ($group_result->num_rows > 0) ? $group_result->fetch_assoc()['id'] : null;

// Handle note deletion (only if the teacher owns the note)
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $check_query = $conn->prepare("SELECT file_path FROM notes WHERE id = ? AND teacher_id = ?");
    $check_query->bind_param("ii", $delete_id, $teacher_id);
    $check_query->execute();
    $check_result = $check_query->get_result();

    if ($check_result->num_rows > 0) {
        $row = $check_result->fetch_assoc();
        $file_path = $row['file_path'];

        if (file_exists($file_path)) {
            unlink($file_path);
        }

        $delete_query = $conn->prepare("DELETE FROM notes WHERE id = ?");
        $delete_query->bind_param("i", $delete_id);
        $delete_query->execute();
        header("Location: notes_teacher.php?success=Note deleted successfully.");
        exit();
    } else {
        header("Location: notes_teacher.php?error=Unauthorized deletion attempt.");
        exit();
    }
}

// Fetch notes uploaded by the teacher
$query = "SELECT id, title, description, file_path, uploaded_at FROM notes WHERE teacher_id = ? ORDER BY uploaded_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notes &mdash; PrepPanda</title>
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
                        <span>Study Resources</span>
                    </span>
                    <h2>Upload <span class="heading-light">Course Notes</span></h2>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="success"><?= htmlspecialchars($_GET['success']); ?></div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="error"><?= htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form action="upload_notes.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="group_id" value="<?= (int)$group ?>">

                <div class="form-grid-2">
                    <div class="field">
                        <label for="title">Note Title</label>
                        <input type="text" id="title" name="title" placeholder="e.g. Chapter 4 Revision Slides" required>
                    </div>

                    <div class="field">
                        <label for="file">PDF Document</label>
                        <input type="file" id="file" name="file" accept="application/pdf" required>
                    </div>

                    <div class="field form-span-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="Brief summary of topics covered in these notes..." required></textarea>
                    </div>

                    <div>
                        <button type="submit" class="btn">Upload Notes &rarr;</button>
                    </div>
                </div>
            </form>
        </section>

        <section class="bento-card panel-card">
            <div class="panel-header">
                <h3>Uploaded <span class="heading-light">Notes</span></h3>
                <span class="badge badge-accent"><?= (int)$result->num_rows ?> Published</span>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Uploaded At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()) : ?>
                            <tr>
                                <td><strong style="color:var(--ink);"><?= htmlspecialchars($row['title']); ?></strong></td>
                                <td><?= htmlspecialchars($row['description']); ?></td>
                                <td><span class="time-pill"><?= date("d M Y, h:i A", strtotime($row['uploaded_at'])); ?></span></td>
                                <td>
                                    <div class="action-group">
                                        <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" download class="btn btn-secondary btn-sm">Download &darr;</a>
                                        <a href="notes_teacher.php?delete_id=<?= (int)$row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this note?');">Delete</a>
                                    </div>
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
                    <h3>No notes uploaded yet</h3>
                    <p>Upload your first PDF study resource above to share it instantly with your group.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
