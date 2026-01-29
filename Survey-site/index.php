<?php
require_once __DIR__ . '/includes/auth.php';
start_secure_session();
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . url_path('dashboard.php'));
    exit;
}
header('Location: ' . url_path('login.php'));
exit;
