<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

// Fetch application stats
$uid = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ?");
$stmt->execute([$uid]);
$totalApps = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ? AND status = 'pending'");
$stmt->execute([$uid]);
$pending = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ? AND status = 'accepted'");
$stmt->execute([$uid]);
$accepted = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ? AND status = 'rejected'");
$stmt->execute([$uid]);
$rejected = $stmt->fetchColumn();

// Fetch applications with job details
$stmt = $pdo->prepare("
    SELECT a.*, j.title AS job_title, j.type AS job_type, u.company_name
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN users u ON j.employer_id = u.id
    WHERE a.student_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->execute([$uid]);
$applications = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <!-- Welcome Banner -->
    <div class="welcome-banner animate-in">
        <h2>Hello, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h2>
        <p>Track your job applications and discover new opportunities.</p>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card animate-in">
                <div class="stat-value"><?= $totalApps ?></div>
                <div class="stat-label">Total Applications</div>
                <i class="bi bi-send stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-warning animate-in">
                <div class="stat-value"><?= $pending ?></div>
                <div class="stat-label">Pending</div>
                <i class="bi bi-clock stat-icon" style="color:var(--warning);"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-success animate-in">
                <div class="stat-value"><?= $accepted ?></div>
                <div class="stat-label">Accepted</div>
                <i class="bi bi-check-circle stat-icon" style="color:var(--success);"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-danger animate-in">
                <div class="stat-value"><?= $rejected ?></div>
                <div class="stat-label">Rejected</div>
                <i class="bi bi-x-circle stat-icon" style="color:var(--danger);"></i>
            </div>
        </div>
    </div>

    <!-- Applications Table -->
    <h3 class="section-title"><i class="bi bi-list-check me-2"></i>My Applications</h3>

    <?php if (empty($applications)): ?>
        <div class="empty-state card-custom">
            <i class="bi bi-inbox"></i>
            <h5>No Applications Yet</h5>
            <p>Start browsing jobs and apply to opportunities that match your skills.</p>
            <a href="browse_jobs.php" class="btn btn-accent mt-3">
                <i class="bi bi-search me-1"></i>Browse Jobs
            </a>
        </div>
    <?php else: ?>
        <div class="table-custom">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td class="fw-600"><?= htmlspecialchars($app['job_title']) ?></td>
                            <td><?= htmlspecialchars($app['company_name'] ?? 'N/A') ?></td>
                            <td><span class="badge-status badge-<?= $app['job_type'] ?>"><?= ucfirst($app['job_type']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($app['applied_at'])) ?></td>
                            <td><span class="badge-status badge-<?= $app['status'] ?>"><?= ucfirst($app['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
