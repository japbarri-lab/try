<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['teacher', 'admin']);

$surveyId = (int)($_GET['survey_id'] ?? 0);
if (!$surveyId) {
    http_response_code(400);
    exit('Missing survey.');
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="survey-'.$surveyId.'-responses.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Question', 'Answer', 'Score', 'Submitted']);

$stmt = $pdo->prepare('SELECT q.question_text, a.answer_text, a.score, r.submitted_at
    FROM survey_answers a
    JOIN survey_questions q ON q.id = a.question_id
    JOIN survey_responses r ON r.id = a.response_id
    WHERE q.survey_id = ? AND r.is_draft = 0');
$stmt->execute([$surveyId]);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($out, [$row['question_text'], $row['answer_text'], $row['score'], $row['submitted_at']]);
}
fclose($out);
exit;
