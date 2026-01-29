<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_login();
$user = current_user();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM surveys WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$survey = $stmt->fetch();
if (!$survey) {
    http_response_code(404);
    exit('Survey not found.');
}

$qStmt = $pdo->prepare('SELECT * FROM survey_questions WHERE survey_id = ? ORDER BY order_no');
$qStmt->execute([$id]);
$questions = $qStmt->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="page__header">
    <div>
        <p class="muted">Survey</p>
        <h1><?= htmlspecialchars($survey['title']) ?></h1>
        <p><?= htmlspecialchars($survey['description']) ?></p>
    </div>
    <div class="badge"><?= $survey['is_anonymous'] ? 'Anonymous' : 'Tracked' ?></div>
</section>

<form class="card form" method="POST" action="<?= htmlspecialchars(url_path('api/submit_response.php')) ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="survey_id" value="<?= (int)$survey['id'] ?>">
    <?php foreach ($questions as $idx => $q): ?>
        <div class="question">
            <div class="question__header">
                <strong>Q<?= $idx + 1 ?>. <?= htmlspecialchars($q['question_text']) ?></strong>
                <?php if ($q['required']): ?><span class="badge">Required</span><?php endif; ?>
            </div>
            <?php
                $options = $q['options_json'] ? json_decode($q['options_json'], true) : [];
                $name = 'q_' . $q['id'];
                switch ($q['type']) {
                    case 'mcq':
                        foreach ($options as $opt): ?>
                            <label class="option"><input type="radio" name="<?= $name ?>" value="<?= htmlspecialchars($opt) ?>" <?= $q['required'] ? 'required' : '' ?>> <?= htmlspecialchars($opt) ?></label>
                        <?php endforeach;
                        break;
                    case 'checkbox':
                        foreach ($options as $opt): ?>
                            <label class="option"><input type="checkbox" name="<?= $name ?>[]" value="<?= htmlspecialchars($opt) ?>"> <?= htmlspecialchars($opt) ?></label>
                        <?php endforeach;
                        break;
                    case 'likert':
                        echo '<div class="likert">';
                        foreach ($options as $opt): ?>
                            <label class="option"><input type="radio" name="<?= $name ?>" value="<?= htmlspecialchars($opt) ?>" <?= $q['required'] ? 'required' : '' ?>> <?= htmlspecialchars($opt) ?></label>
                        <?php endforeach;
                        echo '</div>';
                        break;
                    case 'longtext':
                        echo '<textarea name="'.$name.'" rows="4" '.($q['required']?'required':'').'></textarea>';
                        break;
                    default:
                        echo '<input type="text" name="'.$name.'" '.($q['required']?'required':'').'>';
                        break;
                }
            ?>
        </div>
    <?php endforeach; ?>
    <div class="form__actions">
        <button class="btn secondary" type="button" data-save-draft>Save Draft</button>
        <button class="btn primary" type="submit">Submit</button>
    </div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
