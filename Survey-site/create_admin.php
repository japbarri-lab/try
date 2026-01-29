<?php
require_once __DIR__ . '/includes/db.php';

$email = 'newadmin@college.edu';
$password = 'NewAdmin123!';

$hash = password_hash($password, PASSWORD_DEFAULT);

// If email exists, update; else insert
$sql = 'INSERT INTO users (name, email, password_hash, role, status)
        VALUES (:name, :email, :hash, "admin", "approved")
        ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = "admin", status = "approved"';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name'  => 'New Admin',
    ':email' => $email,
    ':hash'  => $hash,
]);

echo "Admin ready. Email: {$email} | Password: {$password}";