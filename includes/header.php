<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}
$currentScript = basename($_SERVER['PHP_SELF'] ?? '');
$isLoggedIn = !empty($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';
$dashboardHref = ($role === 'teacher') ? 'dashboard_teacher.php' : 'dashboard_student.php';

$navItems = [];
if ($isLoggedIn) {
    $navItems[] = ['href' => $dashboardHref, 'label' => 'Dashboard', 'match' => ['dashboard_student.php', 'dashboard_teacher.php']];
    if ($role === 'teacher') {
        $navItems[] = ['href' => 'tasks_teacher.php', 'label' => 'Tasks', 'match' => ['tasks_teacher.php', 'create_task.php', 'assign_task.php', 'edit_task.php', 'view_submissions.php']];
        $navItems[] = ['href' => 'notes_teacher.php', 'label' => 'Notes', 'match' => ['notes_teacher.php']];
    } elseif ($role === 'student') {
        $navItems[] = ['href' => 'tasks_student.php', 'label' => 'Tasks', 'match' => ['tasks_student.php']];
        $navItems[] = ['href' => 'notes_student.php', 'label' => 'Notes', 'match' => ['notes_student.php']];
        $navItems[] = ['href' => 'timetable.php', 'label' => 'Timetable', 'match' => ['timetable.php', 'edit_timetable.php']];
    }
    $navItems[] = ['href' => 'profile.php', 'label' => 'Profile', 'match' => ['profile.php']];
} else {
    $navItems[] = ['href' => 'index.php', 'label' => 'Home', 'match' => ['index.php']];
    $navItems[] = ['href' => 'index.php#features', 'label' => 'Features', 'match' => []];
    $navItems[] = ['href' => 'about.php', 'label' => 'About', 'match' => ['about.php']];
}
?>
<script>
(function(){try{if(localStorage.getItem('preppanda-theme')==='light'){document.documentElement.setAttribute('data-theme','light');}}catch(e){}})();
</script>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= $isLoggedIn ? $dashboardHref : 'index.php' ?>" class="brand-link" aria-label="PrepPanda Home">
            <span class="brand-logo-wrap">
                <img src="assets/images/Logo.png" alt="PrepPanda Logo">
            </span>
            <span class="brand-name">Prep<span>Panda</span></span>
        </a>

        <nav class="nav-pill-group" aria-label="Primary Navigation">
            <?php foreach ($navItems as $item):
                $active = in_array($currentScript, $item['match'], true);
            ?>
                <a href="<?= htmlspecialchars($item['href']) ?>" class="nav-link<?= $active ? ' is-active' : '' ?>"><?= htmlspecialchars($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="header-actions">
            <?php if ($isLoggedIn && $role !== ''): ?>
                <span class="role-chip"><?= htmlspecialchars($role) ?></span>
            <?php endif; ?>

            <button type="button" class="icon-btn" data-theme-toggle aria-label="Toggle color theme" title="Toggle color theme">
                <svg class="icon-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                </svg>
                <svg class="icon-moon" style="display:none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>

            <?php if ($isLoggedIn): ?>
                <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
            <?php else: ?>
                <?php if ($currentScript !== 'login.php'): ?>
                    <a href="login.php" class="btn btn-secondary btn-sm">Sign in</a>
                <?php endif; ?>
                <?php if ($currentScript !== 'signup.php'): ?>
                    <a href="signup.php" class="btn btn-sm">Get Started</a>
                <?php endif; ?>
            <?php endif; ?>

            <button type="button" class="icon-btn mobile-menu-btn" data-mobile-menu-toggle aria-expanded="false" aria-controls="mobileDrawer" aria-label="Open menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="4" y1="7" x2="20" y2="7"></line>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="17" x2="20" y2="17"></line>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobileDrawer" class="mobile-drawer" role="region" aria-label="Mobile Navigation">
        <?php foreach ($navItems as $item):
            $active = in_array($currentScript, $item['match'], true);
        ?>
            <a href="<?= htmlspecialchars($item['href']) ?>" class="nav-link<?= $active ? ' is-active' : '' ?>"><?= htmlspecialchars($item['label']) ?></a>
        <?php endforeach; ?>
        <div class="mobile-drawer-divider"></div>
        <?php if ($isLoggedIn): ?>
            <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-secondary btn-sm">Sign in</a>
            <a href="signup.php" class="btn btn-sm">Get Started</a>
        <?php endif; ?>
    </div>
</header>
