<?php
start_secure_session();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School-Based Survey System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(url_path('css/style.css')) ?>">
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.APP_BASE = <?= json_encode(app_base_url()) ?>;
    </script>
    <script defer src="<?= htmlspecialchars(url_path('js/main.js')) ?>"></script>
</head>
<body>
    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar__header">
                <span class="logo">COL Survey</span>
                <button class="sidebar__close" id="sidebarClose" aria-label="Close menu">×</button>
            </div>
            <nav>
                <a href="<?= htmlspecialchars(url_path('dashboard.php')) ?>">Dashboard</a>
                <a href="<?= htmlspecialchars(url_path('surveys.php')) ?>">Surveys</a>
                <?php if ($user && $user['role'] !== 'student'): ?>
                    <a href="<?= htmlspecialchars(url_path('create-survey.php')) ?>">Create Survey</a>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'admin'): ?>
                    <a href="<?= htmlspecialchars(url_path('users.php')) ?>">Users</a>
                <?php endif; ?>
                <a href="<?= htmlspecialchars(url_path('analytics.php')) ?>">Analytics</a>
                <a href="<?= htmlspecialchars(url_path('logout.php')) ?>" class="danger">Logout</a>
            </nav>
        </aside>
        <div class="content">
            <header class="topbar">
                <button class="hamburger" id="sidebarToggle" aria-label="Open menu">☰</button>
                <div class="topbar__right">
                    <?php if ($user): ?>
                        <div class="user-pill">
                            <span class="avatar"><?= htmlspecialchars($user['name'][0] ?? 'U') ?></span>
                            <div>
                                <strong><?= htmlspecialchars($user['name']) ?></strong>
                                <small><?= htmlspecialchars($user['role']) ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </header>
            <main class="page">
