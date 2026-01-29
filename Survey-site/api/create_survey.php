<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_role(['teacher', 'admin']);
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !hash_equals($_SESSION['csrf_token'] ?? '', $data['csrf_token'] ?? '')) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF']);
    exit;
}

$title = trim($data['title'] ?? '');
$description = trim($data['description'] ?? '');
if ($title === '') {
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit;
}

$status = ($_SESSION['role'] ?? '') === 'admin' ? 'published' : 'pending';
$type = $data['survey_type'] ?? null;

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO surveys (title, description, created_by, target_role, is_anonymous, open_at, close_at, status, type, created_at) VALUES (?,?,?,?,?,?,?,?,?, NOW())');
    $stmt->execute([
        $title,
        $description,
        $_SESSION['user_id'],
        $data['target_role'] ?: null,
        !empty($data['is_anonymous']) ? 1 : 0,
        $data['open_at'] ?: null,
        $data['close_at'] ?: null,
        $status,
        $type ?: null,
    ]);
    $surveyId = (int)$pdo->lastInsertId();

    $qStmt = $pdo->prepare('INSERT INTO survey_questions (survey_id, order_no, type, question_text, options_json, required) VALUES (?,?,?,?,?,?)');
    foreach ($data['questions'] ?? [] as $idx => $q) {
        $qStmt->execute([
            $surveyId,
            $idx + 1,
            $q['type'] ?? 'text',
            $q['text'] ?? '',
            json_encode($q['options'] ?? []),
            !empty($q['required']) ? 1 : 0,
        ]);
    }
    $pdo->commit();
    $msg = $status === 'published' ? 'Survey published.' : 'Survey saved and pending approval';
    echo json_encode(['success' => true, 'message' => $msg]);
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error saving survey']);
}
