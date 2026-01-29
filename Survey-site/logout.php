<?php
require_once __DIR__ . '/includes/auth.php';
start_secure_session();
session_unset();
session_destroy();
header('Location: ' . url_path('login.php'));
exit;
