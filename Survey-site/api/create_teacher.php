<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name'] ?? '');
$email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
$program = trim($data['program'] ?? '');

if ($name === '' || !$email || $program === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email and program are required.']);
    exit;
}

// Generate a random temporary password
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
$tempPassword = '';
for ($i = 0; $i < 10; $i++) {
    $tempPassword .= $chars[random_int(0, strlen($chars) - 1)];
}

$hash = password_hash($tempPassword, PASSWORD_DEFAULT);

try {
    $sql = 'INSERT INTO users (name, email, password_hash, role, program, status, created_by_admin)
            VALUES (:name, :email, :hash, "teacher", :program, "approved", 1)
            ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role="teacher", program=VALUES(program), status="approved", created_by_admin=1';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':hash' => $hash,
        ':program' => $program,
    ]);

    // TODO: integrate PHPMailer here to email the teacher their credentials.

    echo json_encode([
        'success' => true,
        'message' => 'Teacher account created or updated.',
        'tempPassword' => $tempPassword,
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not create teacher.']);
}

