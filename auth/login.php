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
    header('Location: ' . ($dashboards[$_SESSION['role']] ?? 'login.php'));
    exit;
}

$errors = [];
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $old_email = $email;

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        }
        if (empty($password)) {
            $errors[] = 'Password is required.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Invalid email or password.';
            } elseif ($user['is_banned']) {
                $errors[] = 'Your account has been suspended. Contact support.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role']    = $user['role'];
                $_SESSION['name']    = $user['full_name'];
                $_SESSION['email']   = $user['email'];

                // Regenerate session ID for security
                session_regenerate_id(true);

                $dashboards = [
                    'student'  => '../student/dashboard.php',
                    'employer' => '../employer/dashboard.php',
                    'admin'    => '../admin/dashboard.php',
                ];
                header('Location: ' . ($dashboards[$user['role']] ?? 'login.php'));
                exit;
            }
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
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Sign in to your account</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2" role="alert">
                <ul class="mb-0 ps-3" style="font-size:0.9rem;">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" id="loginForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <div class="mb-3">
                <label class="form-label-custom" for="email">Email Address</label>
                <input type="email" class="form-control form-control-custom" id="email" name="email" value="<?= htmlspecialchars($old_email) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label-custom" for="password">Password</label>
                <input type="password" class="form-control form-control-custom" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-accent w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
            </button>
        </form>

        <p class="text-center mt-3 mb-0" style="font-size:0.9rem;color:var(--text-secondary);">
            Don't have an account? <a href="register.php">Create one</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
