<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About &mdash; PrepPanda</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/style.css?v=2.1">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <section class="landing-section" style="padding-top:42px;">
            <div class="about-hero-grid">
                <div class="bento-card about-story-card">
                    <div>
                        <span class="eyebrow-pill">
                            <span class="eyebrow-dot" aria-hidden="true"></span>
                            <span>About PrepPanda</span>
                        </span>
                    </div>
                    <h1>Built for <span class="heading-light">focused academic collaboration.</span></h1>
                    <p style="font-size:1rem;color:var(--ink-secondary);">
                        PrepPanda is a collaborative study platform designed to help students and teachers manage academic tasks effectively without clutter.
                    </p>
                    <p>
                        With structured group join codes, PDF task tracking, shared course notes, and a weekly timetable planner, PrepPanda simplifies learning and keeps every classroom aligned in one clean workspace.
                    </p>
                    <div class="hero-actions" style="justify-content:flex-start;margin-top:8px;">
                        <a href="signup.php" class="btn">Get Started &rarr;</a>
                        <a href="index.php" class="btn btn-secondary">&larr; Back to Home</a>
                    </div>
                </div>

                <div class="bento-card about-visual-card">
                    <img src="assets/images/PrepPanda Study Companion Infographic.png" alt="PrepPanda Study Companion Overview">
                </div>
            </div>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
