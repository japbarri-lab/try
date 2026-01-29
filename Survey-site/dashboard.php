<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_login();
$user = current_user();

// Fetch simple stats
$pendingStmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM surveys WHERE status = "published"');
$pendingStmt->execute();
$openSurveys = (int) $pendingStmt->fetch()['cnt'];

$myPending = 0;
if ($user['role'] === 'student') {
    $stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM surveys WHERE status = "published" AND (target_role = "student" OR target_role IS NULL)');
    $stmt->execute();
    $myPending = (int) $stmt->fetch()['cnt'];
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="page__header">
    <div>
        <p class="muted">Welcome back</p>
        <h1>Dashboard</h1>
    </div>
    <?php if ($user['role'] === 'student' && $user['student_id']): ?>
        <div class="id-card">
            <div>
                <p class="muted">Student ID</p>
                <strong><?= htmlspecialchars($user['student_id']) ?></strong>
            </div>
            <button class="btn ghost" data-copy="<?= htmlspecialchars($user['student_id']) ?>">Copy</button>
        </div>
    <?php endif; ?>
</section>

<section class="cards-grid">
    <article class="card stat">
        <p class="muted">Open Surveys</p>
        <h2><?= $openSurveys ?></h2>
    </article>
    <?php if ($user['role'] === 'student'): ?>
        <article class="card stat">
            <p class="muted">Your Pending</p>
            <h2><?= $myPending ?></h2>
        </article>
    <?php endif; ?>
    <?php if ($user['role'] !== 'student'): ?>
        <article class="card stat">
            <p class="muted">Create a Survey</p>
            <a class="btn primary" href="<?= htmlspecialchars(url_path('create-survey.php')) ?>">Get started</a>
        </article>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card__header">
        <h3>Recent Surveys</h3>
        <a href="<?= htmlspecialchars(url_path('surveys.php')) ?>" class="link">View all</a>
    </div>
    <div class="table">
        <div class="table__row table__head">
            <span>Title</span>
            <span>Status</span>
            <span>Open</span>
        </div>
        <?php
        $stmt = $pdo->query('SELECT id, title, status, open_at FROM surveys ORDER BY created_at DESC LIMIT 5');
        foreach ($stmt as $row): ?>
            <div class="table__row">
                <span><?= htmlspecialchars($row['title']) ?></span>
                <span><span class="badge"><?= htmlspecialchars($row['status']) ?></span></span>
                <span><?= htmlspecialchars($row['open_at']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
