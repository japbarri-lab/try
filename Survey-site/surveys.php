<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();

$query = 'SELECT id, title, status, open_at, close_at, is_anonymous FROM surveys WHERE status = "published" ORDER BY open_at DESC';
$stmt = $pdo->query($query);
$surveys = $stmt->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="page__header">
    <div>
        <p class="muted">Surveys</p>
        <h1>Available Surveys</h1>
    </div>
    <?php if ($user['role'] !== 'student'): ?>
        <a class="btn primary" href="<?= htmlspecialchars(url_path('create-survey.php')) ?>">New Survey</a>
    <?php endif; ?>
</section>

<section class="card">
    <div class="table">
        <div class="table__row table__head">
            <span>Title</span>
            <span>Status</span>
            <span>Open</span>
            <span></span>
        </div>
        <?php foreach ($surveys as $row): ?>
            <div class="table__row">
                <span><?= htmlspecialchars($row['title']) ?></span>
                <span><span class="badge"><?= htmlspecialchars($row['status']) ?></span></span>
                <span><?= htmlspecialchars($row['open_at']) ?></span>
                <span><a class="btn ghost" href="<?= htmlspecialchars(url_path('take-survey.php')) ?>?id=<?= (int)$row['id'] ?>">Open</a></span>
            </div>
        <?php endforeach; ?>
        <?php if (!$surveys): ?>
            <p class="muted">No surveys yet.</p>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
