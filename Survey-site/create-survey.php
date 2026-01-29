<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_role(['teacher', 'admin']);
$user = current_user();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="page__header">
    <div>
        <p class="muted">Builder</p>
        <h1>Create Survey</h1>
    </div>
</section>

<section class="card">
    <form id="surveyForm" class="form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <label>Title
            <input type="text" name="title" required>
        </label>
        <label>Description
            <textarea name="description" rows="3"></textarea>
        </label>
        <div class="grid">
            <label>Open At
                <input type="datetime-local" name="open_at">
            </label>
            <label>Close At
                <input type="datetime-local" name="close_at">
            </label>
        </div>
        <label>Target Role
            <select name="target_role">
                <option value="">Any</option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
        </label>
        <label>Survey Type
            <select name="survey_type">
                <option value="">Standard</option>
                <option value="course-specific">Course-Specific</option>
                <option value="teacher-only">Teacher-Only</option>
                <option value="all-students">All Students</option>
                <option value="cross-program">Cross-Program</option>
            </select>
        </label>
        <label><input type="checkbox" name="is_anonymous" value="1"> Anonymous</label>

        <div class="builder">
            <div class="builder__header">
                <h3>Questions</h3>
                <button class="btn ghost" type="button" id="addQuestion">Add Question</button>
            </div>
            <div id="questionList" class="builder__list"></div>
        </div>
        <div class="form__actions">
            <button class="btn secondary" type="button" id="saveDraft">Save Draft</button>
            <button class="btn primary" type="submit">
                <?= $user['role'] === 'admin' ? 'Publish Survey' : 'Submit for Approval' ?>
            </button>
        </div>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
