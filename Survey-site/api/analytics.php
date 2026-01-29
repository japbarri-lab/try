<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['teacher', 'admin']);
header('Content-Type: application/json');

$surveyId = (int)($_GET['survey_id'] ?? 0);
if (!$surveyId) {
    echo json_encode(['labels' => [], 'counts' => [], 'rows' => []]);
    exit;
}

$stmt = $pdo->prepare('SELECT q.id, q.question_text, AVG(a.score) AS avg_score, COUNT(a.id) AS cnt
    FROM survey_questions q
    LEFT JOIN survey_answers a ON a.question_id = q.id
    LEFT JOIN survey_responses r ON r.id = a.response_id AND r.is_draft = 0
    WHERE q.survey_id = ?
    GROUP BY q.id
    ORDER BY q.order_no');
$stmt->execute([$surveyId]);
$rows = [];
$labels = [];
$counts = [];
foreach ($stmt as $row) {
    $rows[] = [
        'question' => $row['question_text'],
        'avg' => $row['avg_score'] ? number_format((float)$row['avg_score'], 2) : '—',
        'count' => (int)$row['cnt'],
    ];
    $labels[] = $row['question_text'];
    $counts[] = (int)$row['cnt'];
}

echo json_encode(['labels' => $labels, 'counts' => $counts, 'rows' => $rows]);
