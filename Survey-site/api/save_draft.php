<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$surveyId = (int)($data['survey_id'] ?? 0);
if (!$surveyId) {
    echo json_encode(['success' => false, 'message' => 'Missing survey']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO survey_responses (survey_id, user_id, submitted_at, is_draft) VALUES (?,?,NOW(),1)');
    $stmt->execute([$surveyId, $_SESSION['user_id']]);
    $responseId = (int)$pdo->lastInsertId();

    $aStmt = $pdo->prepare('INSERT INTO survey_answers (response_id, question_id, answer_text, answer_json, score) VALUES (?,?,?,?,?)');
    foreach ($data['answers'] ?? [] as $qId => $answer) {
        $text = is_array($answer) ? null : $answer;
        $json = is_array($answer) ? json_encode($answer) : null;
        $score = is_numeric($answer) ? (int)$answer : null;
        $aStmt->execute([$responseId, $qId, $text, $json, $score]);
    }
    echo json_encode(['success' => true, 'message' => 'Draft saved']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save draft']);
}
