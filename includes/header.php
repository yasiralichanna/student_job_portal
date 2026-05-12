<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/session_check.php';

$base = '/WE%20Project';
$role = currentRole();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Job Portal — Find part-time jobs, internships, and full-time opportunities tailored for students.">
    <title>Student Job Portal</title>

    <!-- Google Fonts: Sora + DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">

    <!-- Theme JS (load early to prevent flash) -->
    <script src="<?= $base ?>/assets/js/theme.js"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top" id="main-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?= $base ?>/">
            <i class="bi bi-briefcase-fill brand-icon"></i>
            <span>JobPortal</span>
        </a>
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <button class="theme-toggle-btn" id="theme-toggle-mobile" onclick="toggleTheme()" aria-label="Toggle theme">
                🌙
            </button>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <?php if (!isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/auth/login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/auth/register.php"><i class="bi bi-person-plus me-1"></i>Register</a>
                    </li>

                <?php elseif ($role === 'student'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/student/browse_jobs.php"><i class="bi bi-search me-1"></i>Browse Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/student/dashboard.php"><i class="bi bi-grid-1x2 me-1"></i>My Applications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-user" href="#">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['name']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger-custom" href="<?= $base ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                    </li>

                <?php elseif ($role === 'employer'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/employer/dashboard.php"><i class="bi bi-grid-1x2 me-1"></i>My Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/employer/post_job.php"><i class="bi bi-plus-circle me-1"></i>Post Job</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-user" href="#">
                            <i class="bi bi-building me-1"></i><?= htmlspecialchars($_SESSION['name']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger-custom" href="<?= $base ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                    </li>

                <?php elseif ($role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/manage_users.php"><i class="bi bi-people me-1"></i>Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/admin/manage_jobs.php"><i class="bi bi-briefcase me-1"></i>Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-user" href="#">
                            <i class="bi bi-shield-check me-1"></i><?= htmlspecialchars($_SESSION['name']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger-custom" href="<?= $base ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
            <!-- Desktop Theme Toggle -->
            <button class="theme-toggle-btn d-none d-lg-flex ms-2" id="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme">
                🌙
            </button>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : ($flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'info')) ?> alert-dismissible fade show flash-alert" role="alert" id="flash-alert">
        <i class="bi bi-<?= $flash['type'] === 'error' ? 'x-circle' : ($flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'warning' ? 'exclamation-triangle' : 'info-circle')) ?> me-2"></i>
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>

<main class="main-content">
