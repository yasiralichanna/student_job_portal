<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $dashboards = [
        'student'  => '../student/dashboard.php',
        'employer' => '../employer/dashboard.php',
        'admin'    => '../admin/dashboard.php',
    ];
    header('Location: ' . ($dashboards[$_SESSION['role']] ?? '../auth/login.php'));
    exit;
}

$errors = [];
$old = ['full_name' => '', 'email' => '', 'role' => 'student', 'company_name' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    } else {
        $full_name    = trim($_POST['full_name'] ?? '');
        $email        = trim($_POST['email'] ?? '');
        $password     = $_POST['password'] ?? '';
        $confirm      = $_POST['confirm_password'] ?? '';
        $role         = $_POST['role'] ?? 'student';
        $company_name = trim($_POST['company_name'] ?? '');

        $old = compact('full_name', 'email', 'role', 'company_name');

        if (empty($full_name)) $errors[] = 'Full name is required.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';
        if (!in_array($role, ['student', 'employer'])) $errors[] = 'Invalid role selected.';
        if ($role === 'employer' && empty($company_name)) $errors[] = 'Company name is required for employers.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with this email already exists.';
            }
        }

        if (empty($errors)) {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, company_name) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $hashed, $role, $role === 'employer' ? $company_name : null]);

            setFlash('success', 'Account created successfully! Please sign in.');
            header('Location: login.php');
            exit;
        }
    }
}

$csrf = generateCSRFToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card animate-in">
        <div class="auth-logo">
            <i class="bi bi-briefcase-fill"></i>
        </div>
        <h1 class="auth-title">Create Account</h1>
        <p class="auth-subtitle">Join the portal and start your journey</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2" role="alert">
                <ul class="mb-0 ps-3" style="font-size:0.9rem;">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" id="registerForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <div class="mb-3">
                <label class="form-label-custom" for="full_name">Full Name</label>
                <input type="text" class="form-control form-control-custom" id="full_name" name="full_name" value="<?= htmlspecialchars($old['full_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label-custom" for="email">Email Address</label>
                <input type="email" class="form-control form-control-custom" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label-custom" for="password">Password</label>
                <input type="password" class="form-control form-control-custom" id="password" name="password" minlength="8" required>
                <div class="form-text" style="color:var(--text-secondary);font-size:0.8rem;">Minimum 8 characters</div>
            </div>

            <div class="mb-3">
                <label class="form-label-custom" for="confirm_password">Confirm Password</label>
                <input type="password" class="form-control form-control-custom" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="mb-3">
                <label class="form-label-custom">I am a...</label>
                <div class="role-toggle">
                    <input type="radio" name="role" id="role_student" value="student" <?= $old['role'] === 'student' ? 'checked' : '' ?>>
                    <label for="role_student"><i class="bi bi-mortarboard me-1"></i>Student</label>
                    <input type="radio" name="role" id="role_employer" value="employer" <?= $old['role'] === 'employer' ? 'checked' : '' ?>>
                    <label for="role_employer"><i class="bi bi-building me-1"></i>Employer</label>
                </div>
            </div>

            <div class="mb-3" id="company_field" style="display: <?= $old['role'] === 'employer' ? 'block' : 'none' ?>;">
                <label class="form-label-custom" for="company_name">Company Name</label>
                <input type="text" class="form-control form-control-custom" id="company_name" name="company_name" value="<?= htmlspecialchars($old['company_name']) ?>">
            </div>

            <button type="submit" class="btn btn-accent w-100 py-2 mt-2">
                <i class="bi bi-person-plus me-1"></i>Create Account
            </button>
        </form>

        <p class="text-center mt-3 mb-0" style="font-size:0.9rem;color:var(--text-secondary);">
            Already have an account? <a href="login.php">Sign In</a>
        </p>
    </div>
</div>

<script>
// Toggle company name field
document.querySelectorAll('input[name="role"]').forEach(function(r) {
    r.addEventListener('change', function() {
        var cf = document.getElementById('company_field');
        cf.style.display = this.value === 'employer' ? 'block' : 'none';
    });
});

// Client-side validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    var pw = document.getElementById('password').value;
    var cpw = document.getElementById('confirm_password').value;
    if (pw.length < 8) { e.preventDefault(); alert('Password must be at least 8 characters.'); return; }
    if (pw !== cpw) { e.preventDefault(); alert('Passwords do not match.'); return; }
    var role = document.querySelector('input[name="role"]:checked');
    if (role && role.value === 'employer') {
        var cn = document.getElementById('company_name').value.trim();
        if (!cn) { e.preventDefault(); alert('Company name is required for employers.'); }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
