<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$surveyId = (int)($data['survey_id'] ?? 0);
$action = $data['action'] ?? 'approve';
if (!$surveyId) {
    echo json_encode(['success' => false, 'message' => 'Missing survey']);
    exit;
}

$status = $action === 'reject' ? 'rejected' : 'published';
$note = trim($data['note'] ?? '');
try {
    $stmt = $pdo->prepare('UPDATE surveys SET status=? WHERE id=?');
    $stmt->execute([$status, $surveyId]);

    $stmt2 = $pdo->prepare('INSERT INTO approvals (survey_id, approver_id, status, note, decided_at) VALUES (?,?,?,?,NOW())');
    $stmt2->execute([$surveyId, $_SESSION['user_id'], $status, $note]);

    echo json_encode(['success' => true, 'message' => "Survey {$status}"]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not update survey']);
}
