<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';
$userId = (int)($data['user_id'] ?? 0);
if (!$userId || !in_array($action, ['approve', 'reject'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

try {
    if ($action === 'approve') {
        // Generate Student ID
        $year = date('Y');
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE student_id LIKE ?');
        $stmt->execute(["COL{$year}%"]);
        $seq = (int)$stmt->fetchColumn() + 1;
        $studentId = sprintf('COL%s%04d', $year, $seq);

        $stmt = $pdo->prepare('UPDATE users SET status="approved", student_id=? WHERE id=?');
        $stmt->execute([$studentId, $userId]);
        echo json_encode(['success' => true, 'message' => 'Approved', 'student_id' => $studentId]);
    } else {
        $stmt = $pdo->prepare('UPDATE users SET status="rejected" WHERE id=?');
        $stmt->execute([$userId]);
        echo json_encode(['success' => true, 'message' => 'Rejected']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
