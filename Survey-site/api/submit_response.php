<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();
verify_csrf();

$surveyId = (int)($_POST['survey_id'] ?? 0);
if (!$surveyId) {
    http_response_code(400);
    exit('Missing survey.');
}

// Ensure survey is published and within open/close window
$sStmt = $pdo->prepare('SELECT status, open_at, close_at FROM surveys WHERE id = ?');
$sStmt->execute([$surveyId]);
$survey = $sStmt->fetch();
if (!$survey || $survey['status'] !== 'published') {
    http_response_code(400);
    exit('Survey is not available.');
}
$now = new DateTimeImmutable();
if ($survey['open_at'] && $now < new DateTimeImmutable($survey['open_at'])) {
    http_response_code(400);
    exit('Survey is not yet open.');
}
if ($survey['close_at'] && $now > new DateTimeImmutable($survey['close_at'])) {
    http_response_code(400);
    exit('Survey is closed.');
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO survey_responses (survey_id, user_id, submitted_at, is_draft) VALUES (?,?,NOW(),0)');
    $stmt->execute([$surveyId, $_SESSION['user_id']]);
    $responseId = (int)$pdo->lastInsertId();

    $qStmt = $pdo->prepare('SELECT id, type FROM survey_questions WHERE survey_id = ?');
    $qStmt->execute([$surveyId]);
    $questions = $qStmt->fetchAll();

    $aStmt = $pdo->prepare('INSERT INTO survey_answers (response_id, question_id, answer_text, answer_json, score) VALUES (?,?,?,?,?)');
    foreach ($questions as $q) {
        $name = 'q_' . $q['id'];
        $val = $_POST[$name] ?? null;
        $score = null;
        $json = null;
        $text = null;
        if (is_array($val)) {
            $json = json_encode($val);
        } else {
            $text = $val;
        }
        if ($q['type'] === 'likert' && $val !== null) {
            $score = (int)$val;
        }
        $aStmt->execute([$responseId, $q['id'], $text, $json, $score]);
    }
    $pdo->commit();
    header('Location: ' . url_path('surveys.php') . '?done=1');
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    http_response_code(500);
    exit('Could not submit.');
}
