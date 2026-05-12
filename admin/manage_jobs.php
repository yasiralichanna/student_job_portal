<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_job'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid form submission.');
    } else {
        $job_id = intval($_POST['job_id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE jobs SET is_deleted = 1 WHERE id = ?");
        $stmt->execute([$job_id]);
        setFlash('success', 'Job deleted successfully.');
    }
    header('Location: manage_jobs.php' . (isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : ''));
    exit;
}

// Search
$search = trim($_GET['search'] ?? '');
$where = ["j.is_deleted = 0"];
$params = [];

if ($search !== '') {
    $where[] = "(j.title LIKE ? OR u.company_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql = "SELECT j.*, u.company_name, u.full_name AS employer_name FROM jobs j JOIN users u ON j.employer_id = u.id WHERE " . implode(' AND ', $where) . " ORDER BY j.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

$csrf = generateCSRFToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <h2 class="section-title"><i class="bi bi-briefcase me-2"></i>Manage Jobs</h2>

    <!-- Search -->
    <div class="filter-bar animate-in">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-9">
                <label class="form-label-custom" for="search">Search</label>
                <input type="text" class="form-control form-control-custom" id="search" name="search" placeholder="Job title or employer name..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-search me-1"></i>Search</button>
            </div>
        </form>
    </div>

    <?php if (empty($jobs)): ?>
        <div class="empty-state card-custom">
            <i class="bi bi-briefcase"></i>
            <h5>No Jobs Found</h5>
            <p>No job listings match the current search.</p>
        </div>
    <?php else: ?>
        <div class="table-custom">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Employer</th>
                            <th>Posted</th>
                            <th>Deadline</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td class="fw-600"><?= htmlspecialchars($job['title']) ?></td>
                            <td><?= htmlspecialchars($job['company_name'] ?? $job['employer_name']) ?></td>
                            <td><?= date('M d, Y', strtotime($job['created_at'])) ?></td>
                            <td><?= date('M d, Y', strtotime($job['deadline'])) ?></td>
                            <td><span class="badge-status badge-<?= $job['type'] ?>"><?= ucfirst($job['type']) ?></span></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                    <input type="hidden" name="delete_job" value="1">
                                    <button type="submit" class="btn btn-danger-custom btn-sm" onclick="return confirm('Delete this job listing?');"><i class="bi bi-trash me-1"></i>Delete</button>
                                </form>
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
