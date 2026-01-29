<?php
require_once __DIR__ . '/includes/auth.php';
require_role(['teacher', 'admin']);
$surveys = $pdo->query('SELECT id, title FROM surveys ORDER BY created_at DESC')->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="page__header">
    <div>
        <p class="muted">Analytics</p>
        <h1>Survey Insights</h1>
    </div>
</section>

<section class="card">
    <label>Select Survey
        <select id="analyticsSurvey">
            <?php foreach ($surveys as $s): ?>
                <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <canvas id="chartResponses" height="120"></canvas>
    <div id="analyticsTable" class="table mt"></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
