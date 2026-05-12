<?php
require_once __DIR__ . '/includes/session_check.php';

// If logged in, redirect to dashboard
if (isLoggedIn()) {
    $dashboards = [
        'student'  => 'student/dashboard.php',
        'employer' => 'employer/dashboard.php',
        'admin'    => 'admin/dashboard.php',
    ];
    header('Location: ' . ($dashboards[$_SESSION['role']] ?? 'auth/login.php'));
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center" style="min-height:calc(100vh - 280px);">
        <div class="col-lg-6 animate-in">
            <div style="margin-bottom:1rem;">
                <span class="badge-status badge-part-time" style="font-size:0.85rem;padding:0.4rem 1rem;">🚀 Student Job Portal</span>
            </div>
            <h1 class="heading" style="font-size:2.8rem;line-height:1.15;margin-bottom:1rem;">
                Find Your <span style="color:var(--accent);">Dream Job</span><br>
                While You Study
            </h1>
            <p style="font-size:1.1rem;color:var(--text-secondary);line-height:1.7;max-width:500px;margin-bottom:2rem;">
                Discover part-time jobs, internships, and full-time opportunities 
                tailored for students. Connect with top employers and launch your career today.
            </p>
            <div class="d-flex gap-3 flex-wrap">
                <a href="auth/register.php" class="btn btn-accent btn-lg px-4">
                    <i class="bi bi-rocket-takeoff me-2"></i>Get Started
                </a>
                <a href="auth/login.php" class="btn btn-outline-accent btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </a>
            </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block text-center animate-in">
            <!-- Decorative illustration using icons -->
            <div style="position:relative;padding:3rem;">
                <div style="width:320px;height:320px;margin:0 auto;background:var(--accent-light);border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative;">
                    <i class="bi bi-briefcase-fill" style="font-size:6rem;color:var(--accent);opacity:0.6;"></i>
                    <!-- Floating badges -->
                    <div style="position:absolute;top:20px;right:30px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:0.6rem 1rem;box-shadow:var(--shadow);animation:float 3s ease-in-out infinite;">
                        <i class="bi bi-mortarboard-fill me-1" style="color:var(--teal);"></i>
                        <span style="font-size:0.8rem;font-weight:600;">Students</span>
                    </div>
                    <div style="position:absolute;bottom:30px;left:10px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:0.6rem 1rem;box-shadow:var(--shadow);animation:float 3s ease-in-out 1s infinite;">
                        <i class="bi bi-building-fill me-1" style="color:var(--accent);"></i>
                        <span style="font-size:0.8rem;font-weight:600;">Employers</span>
                    </div>
                    <div style="position:absolute;top:60px;left:0;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:0.6rem 1rem;box-shadow:var(--shadow);animation:float 3s ease-in-out 0.5s infinite;">
                        <i class="bi bi-check-circle-fill me-1" style="color:var(--success);"></i>
                        <span style="font-size:0.8rem;font-weight:600;">Hired!</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row g-4 py-5">
        <div class="col-12 text-center mb-3">
            <h2 class="heading" style="font-size:1.8rem;">How It Works</h2>
            <p style="color:var(--text-secondary);max-width:500px;margin:0 auto;">Three simple steps to connect students with opportunities.</p>
        </div>
        <div class="col-md-4">
            <div class="card-custom text-center p-4">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--accent-light);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="bi bi-person-plus-fill" style="font-size:1.5rem;color:var(--accent);"></i>
                </div>
                <h5 class="heading" style="font-size:1.05rem;">1. Create Account</h5>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Register as a student or employer in seconds.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom text-center p-4">
                <div style="width:56px;height:56px;border-radius:14px;background:rgba(0,217,166,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="bi bi-search" style="font-size:1.5rem;color:var(--teal);"></i>
                </div>
                <h5 class="heading" style="font-size:1.05rem;">2. Browse & Apply</h5>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Search jobs by type, location, or keywords and apply instantly.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom text-center p-4">
                <div style="width:56px;height:56px;border-radius:14px;background:rgba(34,197,94,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="bi bi-rocket-takeoff" style="font-size:1.5rem;color:var(--success);"></i>
                </div>
                <h5 class="heading" style="font-size:1.05rem;">3. Get Hired</h5>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Track your applications and land your dream position.</p>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
