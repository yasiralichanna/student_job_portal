<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

// Stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$totalEmployers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'employer'")->fetchColumn();
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs WHERE is_deleted = 0")->fetchColumn();
$totalApps = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();

// Recent activity — latest 10 users and jobs
$recentUsers = $pdo->query("SELECT full_name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentJobs = $pdo->query("SELECT j.title, u.company_name, j.created_at FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.is_deleted = 0 ORDER BY j.created_at DESC LIMIT 5")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <div class="welcome-banner animate-in" style="background:linear-gradient(135deg,#6C63FF 0%,#00D9A6 100%);">
        <h2>Admin Dashboard 🛡️</h2>
        <p>Overview of the entire platform.</p>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="stat-card animate-in">
                <div class="stat-value"><?= $totalUsers ?></div>
                <div class="stat-label">Total Users</div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card stat-teal animate-in">
                <div class="stat-value"><?= $totalStudents ?></div>
                <div class="stat-label">Students</div>
                <i class="bi bi-mortarboard stat-icon" style="color:var(--teal);"></i>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card stat-warning animate-in">
                <div class="stat-value"><?= $totalEmployers ?></div>
                <div class="stat-label">Employers</div>
                <i class="bi bi-building stat-icon" style="color:var(--warning);"></i>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card stat-success animate-in">
                <div class="stat-value"><?= $totalJobs ?></div>
                <div class="stat-label">Jobs</div>
                <i class="bi bi-briefcase stat-icon" style="color:var(--success);"></i>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card stat-danger animate-in">
                <div class="stat-value"><?= $totalApps ?></div>
                <div class="stat-label">Applications</div>
                <i class="bi bi-send stat-icon" style="color:var(--danger);"></i>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="manage_users.php" class="card-custom d-block text-decoration-none p-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--accent-light);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-people-fill" style="font-size:1.4rem;color:var(--accent);"></i>
                    </div>
                    <div>
                        <h5 class="heading mb-0" style="font-size:1rem;color:var(--text-primary);">Manage Users</h5>
                        <small style="color:var(--text-secondary);">Ban/unban student and employer accounts</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="manage_jobs.php" class="card-custom d-block text-decoration-none p-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(0,217,166,0.12);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-briefcase-fill" style="font-size:1.4rem;color:var(--teal);"></i>
                    </div>
                    <div>
                        <h5 class="heading mb-0" style="font-size:1rem;color:var(--text-primary);">Manage Jobs</h5>
                        <small style="color:var(--text-secondary);">Remove spam or fake job listings</small>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row g-3">
        <div class="col-md-6">
            <h3 class="section-title"><i class="bi bi-person-plus me-2"></i>Recent Registrations</h3>
            <div class="table-custom">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Name</th><th>Role</th><th>Date</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentUsers as $u): ?>
                            <tr>
                                <td class="fw-600"><?= htmlspecialchars($u['full_name']) ?></td>
                                <td><span class="badge-status badge-<?= $u['role'] === 'student' ? 'internship' : 'part-time' ?>"><?= ucfirst($u['role']) ?></span></td>
                                <td><?= date('M d', strtotime($u['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentUsers)): ?><tr><td colspan="3" class="text-center" style="color:var(--text-secondary);">No users yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h3 class="section-title"><i class="bi bi-megaphone me-2"></i>Recent Job Posts</h3>
            <div class="table-custom">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Title</th><th>Company</th><th>Date</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentJobs as $j): ?>
                            <tr>
                                <td class="fw-600"><?= htmlspecialchars($j['title']) ?></td>
                                <td><?= htmlspecialchars($j['company_name'] ?? 'N/A') ?></td>
                                <td><?= date('M d', strtotime($j['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentJobs)): ?><tr><td colspan="3" class="text-center" style="color:var(--text-secondary);">No jobs yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
