<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = !empty($_SESSION['user_id']);
$dashboardHref = (($_SESSION['role'] ?? '') === 'teacher') ? 'dashboard_teacher.php' : 'dashboard_student.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrepPanda &mdash; Your Smart Study Companion</title>
    <link rel="icon" type="image/png" href="assets/images/Logo.png">
    <link rel="stylesheet" href="assets/css/style.css?v=2.1">
</head>
<body>
    <div class="announcement-bar">
        <span>PrepPanda Workspace &middot; Organize tasks, notes, and timetables in one place</span>
        <span class="announcement-code">STUDENTS &amp; TEACHERS</span>
    </div>

    <?php include 'includes/header.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-orb" aria-hidden="true"></div>
            <div class="hero-inner">
                <div class="eyebrow-pill">
                    <span class="eyebrow-dot" aria-hidden="true"></span>
                    <span>Smart Study Companion &middot; Built for Classrooms</span>
                </div>

                <h1 class="hero-title">
                    UNLOCK <span class="italic-word">YOUR</span> STUDY<br>
                    <span class="text-glow-gradient">SUPERPOWERS</span>
                </h1>

                <p class="hero-subtitle">
                    Connect students and teachers in one focused workspace. Assign tasks, collect PDF submissions, share course notes, and plan weekly timetables effortlessly.
                </p>

                <div class="hero-actions">
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= $dashboardHref ?>" class="btn btn-lg">
                            <span>Open Dashboard</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    <?php else: ?>
                        <a href="signup.php" class="btn btn-lg">
                            <span>Get Started Free</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="login.php" class="btn btn-secondary btn-lg">Sign In</a>
                    <?php endif; ?>
                </div>

                <div class="hero-trust-row">
                    <div class="filter-chip">Task Submissions <span>PDF</span></div>
                    <div class="filter-chip">Shared Notes <span>Live</span></div>
                    <div class="filter-chip">Weekly Timetable <span>7 Days</span></div>
                    <div class="filter-chip">Group Join Codes <span>Instant</span></div>
                </div>
            </div>
        </section>

        <section id="features" class="landing-section">
            <div class="section-header">
                <div>
                    <h2 class="section-heading">Everything you need <span class="heading-light">in one layer</span></h2>
                </div>
                <p class="section-sub">Purpose-built tools for daily coursework&mdash;clean interfaces for students and fast review workflows for teachers.</p>
            </div>

            <div class="showcase-grid">
                <article class="bento-card showcase-card">
                    <div class="showcase-visual">
                        <div class="mini-ui-bar">
                            <div class="mini-dots"><i></i><i></i><i></i></div>
                            <span class="badge badge-ice">Tasks</span>
                        </div>
                        <div class="mini-ui-rows">
                            <div class="mini-row">
                                <span><strong>Algorithms Lab 04</strong> &middot; CS</span>
                                <span class="completed">Submitted</span>
                            </div>
                            <div class="mini-row">
                                <span><strong>Calculus Problem Set</strong></span>
                                <span class="pending">Due Fri</span>
                            </div>
                        </div>
                    </div>
                    <div class="showcase-meta">
                        <h3>Task Management</h3>
                        <span class="badge badge-accent">PDF + Feedback</span>
                    </div>
                    <p class="showcase-desc">Teachers publish assignments with due dates; students upload PDFs and receive direct feedback in one view.</p>
                </article>

                <article class="bento-card showcase-card">
                    <div class="showcase-visual visual-sky">
                        <div class="mini-ui-bar">
                            <div class="mini-dots"><i></i><i></i><i></i></div>
                            <span class="badge badge-ice">Notes</span>
                        </div>
                        <div class="mini-ui-rows">
                            <div class="mini-row">
                                <span><strong>Unit 3 Lecture Slides.pdf</strong></span>
                                <span class="mono" style="font-size:0.72rem;color:var(--sky);">Download</span>
                            </div>
                            <div class="mini-row">
                                <span><strong>Exam Revision Guide.pdf</strong></span>
                                <span class="mono" style="font-size:0.72rem;color:var(--sky);">Download</span>
                            </div>
                        </div>
                    </div>
                    <div class="showcase-meta">
                        <h3>Notes Sharing</h3>
                        <span class="badge badge-accent">Instant Access</span>
                    </div>
                    <p class="showcase-desc">Centralize study guides, slides, and handouts for your entire study group with clean timestamped downloads.</p>
                </article>

                <article class="bento-card showcase-card">
                    <div class="showcase-visual visual-emerald">
                        <div class="mini-ui-bar">
                            <div class="mini-dots"><i></i><i></i><i></i></div>
                            <span class="badge badge-ice">Schedule</span>
                        </div>
                        <div class="mini-ui-rows">
                            <div class="mini-row">
                                <span><strong>Monday</strong> &middot; Physics</span>
                                <span class="mono" style="font-size:0.72rem;">09:00 &ndash; 10:30</span>
                            </div>
                            <div class="mini-row">
                                <span><strong>Wednesday</strong> &middot; Data Structures</span>
                                <span class="mono" style="font-size:0.72rem;">14:00 &ndash; 15:30</span>
                            </div>
                        </div>
                    </div>
                    <div class="showcase-meta">
                        <h3>Weekly Timetable</h3>
                        <span class="badge badge-accent">Structured</span>
                    </div>
                    <p class="showcase-desc">Map out every study block and lecture from Monday to Sunday with quick edits whenever your schedule shifts.</p>
                </article>
            </div>
        </section>

        <section class="landing-section">
            <div class="section-header">
                <h2 class="section-heading">Keep <span class="heading-light">exploring</span></h2>
                <p class="section-sub">Dedicated workspaces tailored for how students learn and how teachers guide groups.</p>
            </div>

            <div class="role-bento-grid">
                <a href="<?= $isLoggedIn ? $dashboardHref : 'signup.php' ?>" class="bento-card role-bento-card">
                    <div class="role-bento-top">
                        <div class="role-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                            </svg>
                        </div>
                        <span class="role-arrow-btn" aria-hidden="true">&nearr;</span>
                    </div>
                    <div>
                        <h3>Student <span class="heading-light">Workspace</span></h3>
                        <p>Join your classroom with a 6-character code and stay ahead of every deadline.</p>
                    </div>
                    <ul class="role-checklist">
                        <li>Upload PDF task submissions &amp; read teacher feedback</li>
                        <li>Download curated study notes anytime</li>
                        <li>Build and edit your personal weekly timetable</li>
                    </ul>
                </a>

                <a href="<?= $isLoggedIn ? $dashboardHref : 'signup.php' ?>" class="bento-card role-bento-card">
                    <div class="role-bento-top">
                        <div class="role-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="14" rx="2"></rect>
                                <path d="M8 20h8M12 18v2"></path>
                            </svg>
                        </div>
                        <span class="role-arrow-btn" aria-hidden="true">&nearr;</span>
                    </div>
                    <div>
                        <h3>Teacher <span class="heading-light">Command Hub</span></h3>
                        <p>Create your group automatically on signup and manage everything from one dashboard.</p>
                    </div>
                    <ul class="role-checklist">
                        <li>Shareable group join code with live student count</li>
                        <li>Assign tasks, review student files &amp; leave feedback</li>
                        <li>Publish and manage PDF notes for your cohort</li>
                    </ul>
                </a>
            </div>
        </section>

        <section class="landing-section">
            <div class="bento-card cta-bento">
                <div class="eyebrow-pill">
                    <span class="eyebrow-dot" aria-hidden="true"></span>
                    <span>Ready in under 30 seconds</span>
                </div>
                <h2>Start organizing your semester <span class="heading-light">with clarity.</span></h2>
                <p>Create a free student or teacher account and bring tasks, notes, and timetables together.</p>
                <div class="hero-actions" style="margin-top:0;">
                    <a href="<?= $isLoggedIn ? $dashboardHref : 'signup.php' ?>" class="btn btn-lg">
                        <span><?= $isLoggedIn ? 'Go to Dashboard' : 'Create Free Account' ?></span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="about.php" class="btn btn-secondary btn-lg">Learn More</a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
