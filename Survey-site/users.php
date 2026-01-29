<?php
require_once __DIR__ . '/includes/auth.php';
require_role(['admin']);

$pending = $pdo->query('SELECT id, name, email, program, year_level, status FROM users WHERE role = "student" ORDER BY created_at DESC')->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="page__header">
    <div>
        <p class="muted">Admin</p>
        <h1>User Management</h1>
    </div>
</section>

<section class="card">
    <div class="card__header">
        <h3>Create Teacher</h3>
    </div>
    <form class="form" id="createTeacherForm">
        <label>Full Name
            <input type="text" name="name" required>
        </label>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Program / Department
            <input type="text" name="program" required>
        </label>
        <p class="muted">A secure temporary password will be generated and shown after creation.</p>
        <div class="form__actions">
            <button type="submit" class="btn primary">Create Teacher</button>
        </div>
    </form>
</section>

<section class="card">
    <div class="card__header">
        <h3>Student Accounts</h3>
    </div>
    <div class="table">
        <div class="table__row table__head">
            <span>Name</span>
            <span>Email</span>
            <span>Program</span>
            <span>Status</span>
            <span></span>
        </div>
        <?php foreach ($pending as $u): ?>
            <div class="table__row">
                <span><?= htmlspecialchars($u['name']) ?></span>
                <span><?= htmlspecialchars($u['email']) ?></span>
                <span><?= htmlspecialchars($u['program']) ?></span>
                <span><span class="badge"><?= htmlspecialchars($u['status']) ?></span></span>
                <span class="actions">
                    <button class="btn ghost" data-approve-user="<?= (int)$u['id'] ?>">Approve</button>
                    <button class="btn ghost danger" data-reject-user="<?= (int)$u['id'] ?>">Reject</button>
                </span>
            </div>
        <?php endforeach; ?>
        <?php if (!$pending): ?>
            <p class="muted">No users found.</p>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
