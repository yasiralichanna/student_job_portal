<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('employer');

$uid = $_SESSION['user_id'];

// Fetch employer info
$stmt = $pdo->prepare("SELECT company_name FROM users WHERE id = ?");
$stmt->execute([$uid]);
$employer = $stmt->fetch();

// Stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE employer_id = ? AND is_deleted = 0");
$stmt->execute([$uid]);
$totalJobs = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.employer_id = ? AND j.is_deleted = 0");
$stmt->execute([$uid]);
$totalApps = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE employer_id = ? AND is_deleted = 0 AND deadline >= CURDATE()");
$stmt->execute([$uid]);
$activeJobs = $stmt->fetchColumn();

// Fetch jobs with application count
$stmt = $pdo->prepare("
    SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id = j.id) AS app_count
    FROM jobs j
    WHERE j.employer_id = ? AND j.is_deleted = 0
    ORDER BY j.created_at DESC
");
$stmt->execute([$uid]);
$jobs = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <div class="welcome-banner animate-in">
        <h2>Welcome, <?= htmlspecialchars($employer['company_name'] ?? $_SESSION['name']) ?> 💼</h2>
        <p>Manage your job listings and review applications.</p>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card animate-in">
                <div class="stat-value"><?= $totalJobs ?></div>
                <div class="stat-label">Total Jobs Posted</div>
                <i class="bi bi-briefcase stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-teal animate-in">
                <div class="stat-value"><?= $totalApps ?></div>
                <div class="stat-label">Total Applications</div>
                <i class="bi bi-people stat-icon" style="color:var(--teal);"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-success animate-in">
                <div class="stat-value"><?= $activeJobs ?></div>
                <div class="stat-label">Active Listings</div>
                <i class="bi bi-check2-circle stat-icon" style="color:var(--success);"></i>
            </div>
        </div>
    </div>

    <!-- Post Job CTA -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="section-title mb-0"><i class="bi bi-list-ul me-2"></i>My Job Listings</h3>
        <a href="post_job.php" class="btn btn-accent"><i class="bi bi-plus-circle me-1"></i>Post New Job</a>
    </div>

    <?php if (empty($jobs)): ?>
        <div class="empty-state card-custom">
            <i class="bi bi-megaphone"></i>
            <h5>No Jobs Posted Yet</h5>
            <p>Create your first job listing to start receiving applications from students.</p>
            <a href="post_job.php" class="btn btn-accent mt-3"><i class="bi bi-plus-circle me-1"></i>Post a Job</a>
        </div>
    <?php else: ?>
        <div class="table-custom">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Deadline</th>
                            <th>Applications</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $job):
                            $isExpired = strtotime($job['deadline']) < strtotime('today');
                        ?>
                        <tr>
                            <td class="fw-600"><?= htmlspecialchars($job['title']) ?></td>
                            <td><span class="badge-status badge-<?= $job['type'] ?>"><?= ucfirst($job['type']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($job['deadline'])) ?></td>
                            <td><span class="fw-600"><?= $job['app_count'] ?></span></td>
                            <td>
                                <?php if ($isExpired): ?>
                                    <span class="badge-status badge-expired">Expired</span>
                                <?php else: ?>
                                    <span class="badge-status badge-active">Active</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="view_applications.php?job_id=<?= $job['id'] ?>" class="btn btn-outline-accent btn-sm" title="View Applications"><i class="bi bi-people"></i></a>
                                    <a href="edit_job.php?id=<?= $job['id'] ?>" class="btn btn-outline-accent btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a href="delete_job.php?id=<?= $job['id'] ?>" class="btn btn-danger-custom btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this job?');"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
