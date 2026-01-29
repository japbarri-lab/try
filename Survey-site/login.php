<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
start_secure_session();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role, student_id, status, created_by_admin FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['status'] === 'pending') {
                $error = 'Account pending approval.';
            } elseif ($user['role'] === 'teacher' && (int)($user['created_by_admin'] ?? 0) !== 1) {
                $error = 'Teacher account not enabled. Please contact admin.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['student_id'] = $user['student_id'];
                session_regenerate_id(true);
                header('Location: ' . url_path('dashboard.php'));
                exit;
            }
        } else {
            $error = 'Invalid credentials.';
        }
    } else {
        $error = 'Enter a valid email and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Survey System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(url_path('css/style.css')) ?>">
</head>
<body class="auth-body">
    <main class="auth-card">
        <h1>Welcome back</h1>
        <p class="muted">Sign in to continue</p>
        <?php if ($error): ?>
            <div class="alert danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" class="form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <label>Email
                <input type="email" name="email" required placeholder="you@college.edu">
            </label>
            <label>Password
                <input type="password" name="password" required placeholder="••••••••">
            </label>
            <button type="submit" class="btn primary">Login</button>
            <p class="muted">No account? <a href="<?= htmlspecialchars(url_path('register.php')) ?>">Register as student</a></p>
        </form>
    </main>
</body>
</html>
