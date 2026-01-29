<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
start_secure_session();

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $program = trim($_POST['program'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$email || !$name || !$password || !$program || !$year_level) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, program, year_level, status) VALUES (?, ?, ?, "student", ?, ?, "pending")');
            $stmt->execute([$name, $email, $hash, $program, $year_level]);
            $success = 'Registration submitted. Await admin approval.';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Email already exists.';
            } else {
                error_log($e->getMessage());
                $error = 'Could not register now.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Survey System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(url_path('css/style.css')) ?>">
</head>
<body class="auth-body">
    <main class="auth-card">
        <h1>Student Registration</h1>
        <p class="muted">Submit your details for approval</p>
        <?php if ($error): ?>
            <div class="alert danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <form method="POST" class="form" id="registerForm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <label>Full Name
                <input type="text" name="name" required>
            </label>
            <label>Email
                <input type="email" name="email" required>
            </label>
            <label>Program / Course
                <select name="program" required>
                    <option value="">Select your program</option>
                    <optgroup label="GRADUATE SCHOOL">
                        <option>Doctor of Philosophy in Nursing</option>
                        <option>Doctor in Management</option>
                        <option>Doctor of Education major in: Educational Management</option>
                        <option>Master of Science in Criminal Justice with Specialization in Criminology</option>
                        <option>Master of Arts in Education major in: Educational Management, Guidance &amp; Counseling, Mathematics Education, Filipino, English Language Teaching</option>
                        <option>Master of Arts in Nursing major in: Maternal and Child Nursing, Community Health Nursing, Nursing Education Administration</option>
                        <option>Master in Nursing (Non-Thesis) major in: Maternal and Child Nursing, Community Health Nursing, Nursing Education Administration</option>
                        <option>Master in Public Administration (Thesis &amp; Non-thesis)</option>
                        <option>Master in Business Administration (Thesis &amp; Non-thesis) major in: Hospital and Healthcare Administration</option>
                    </optgroup>
                    <optgroup label="LAW">
                        <option>Juris Doctor</option>
                    </optgroup>
                    <optgroup label="MARITIME EDUCATION">
                        <option>Bachelor of Science in Marine Transportation</option>
                        <option>Bachelor of Science in Marine Engineering</option>
                    </optgroup>
                    <optgroup label="ALLIED HEALTH SCIENCES">
                        <option>Doctor in Dental Medicine</option>
                        <option>Bachelor of Science in Medical Technology</option>
                        <option>Bachelor of Science in Nursing</option>
                        <option>Bachelor of Science in Radiologic Technology</option>
                        <option>Bachelor of Science in Midwifery</option>
                    </optgroup>
                    <optgroup label="CRIMINOLOGY">
                        <option>BS Criminology</option>
                        <option>Criminology Refresher Course</option>
                    </optgroup>
                    <optgroup label="ENGINEERING COURSES">
                        <option>Bachelor of Science in Civil Engineering</option>
                        <option>Bachelor of Science in Electrical Engineering</option>
                        <option>Bachelor of Science in Mechanical Engineering</option>
                    </optgroup>
                    <optgroup label="EDUCATION">
                        <option>Bachelor of Elementary Education-General</option>
                        <option>Bachelor of Early Childhood Education</option>
                        <option>Bachelor of Secondary Education English</option>
                        <option>Bachelor of Secondary Education Filipino</option>
                        <option>Bachelor of Secondary Education Science</option>
                        <option>Bachelor of Secondary Education Social Studies</option>
                        <option>Bachelor of Secondary Education Mathematics</option>
                    </optgroup>
                    <optgroup label="BUSINESS AND MANAGEMENT">
                        <option>Bachelor of Science in Accountancy</option>
                        <option>Bachelor of Science in Management Accounting</option>
                        <option>Bachelor of Science in Hospitality Management</option>
                        <option>Bachelor of Science in Office Administration</option>
                        <option>Bachelor of Science in Business Administration major in: Financial Management</option>
                        <option>Bachelor of Science in Business Administration major in: Marketing Management</option>
                        <option>Bachelor of Science in Business Administration major in: Business Economics</option>
                        <option>Bachelor of Science in Business Administration major in: Human Resource Management</option>
                    </optgroup>
                    <optgroup label="COMPUTER STUDIES">
                        <option>BS Computer Science</option>
                        <option>BS Information Technology</option>
                        <option>Bachelor of Library and Information Science</option>
                    </optgroup>
                    <optgroup label="ARTS AND SCIENCES">
                        <option>Bachelor of Arts in: English Language, History, and Political Science</option>
                        <option>Bachelor of Science in: Biology, Mathematics &amp; Psychology</option>
                    </optgroup>
                    <optgroup label="SOCIAL WORK">
                        <option>Bachelor of Science in Social Work</option>
                    </optgroup>
                    <optgroup label="AGRICULTURE AND FORESTRY">
                        <option>Bachelor of Science in Agriculture</option>
                        <option>Bachelor of Science in Agricultural &amp; Biosystems Engineering</option>
                        <option>Bachelor of Science in Agricultural Technology</option>
                    </optgroup>
                </select>
            </label>
            <label>Year Level
                <input type="text" name="year_level" required>
            </label>
            <label>Password
                <input type="password" name="password" required minlength="8">
            </label>
            <label>Confirm Password
                <input type="password" name="confirm" required>
            </label>
            <button type="submit" class="btn primary">Register</button>
            <p class="muted">Have an account? <a href="<?= htmlspecialchars(url_path('login.php')) ?>">Login</a></p>
        </form>
    </main>
</body>
</html>
