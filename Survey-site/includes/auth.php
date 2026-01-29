<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function start_secure_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        // Ensure session cookie works when app runs in /Survey-site (subfolder)
        $path = app_base_url() ?: '/';
        session_set_cookie_params([
            'path' => $path,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function require_login(): void
{
    start_secure_session();
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . url_path('login.php'));
        exit;
    }
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('Forbidden');
    }
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['name'] ?? '',
        'role' => $_SESSION['role'] ?? '',
        'student_id' => $_SESSION['student_id'] ?? '',
    ];
}
