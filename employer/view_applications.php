<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('employer');

$uid = $_SESSION['user_id'];
$job_id = intval($_GET['job_id'] ?? 0);

// Verify job ownership
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND employer_id = ? AND is_deleted = 0");
$stmt->execute([$job_id, $uid]);
$job = $stmt->fetch();

if (!$job) {
    setFlash('error', 'Job not found or access denied.');
    header('Location: dashboard.php');
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid form submission.');
    } else {
        $app_id = intval($_POST['app_id'] ?? 0);
        $action = $_POST['action'];

        if (in_array($action, ['accepted', 'rejected'])) {
            // Verify the application belongs to this job
            $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ? AND job_id = ?");
            $stmt->execute([$action, $app_id, $job_id]);
            setFlash('success', 'Application ' . $action . ' successfully.');
        }
    }
    header('Location: view_applications.php?job_id=' . $job_id . (isset($_GET['status']) ? '&status=' . $_GET['status'] : ''));
    exit;
}

// Filter by status
$statusFilter = $_GET['status'] ?? '';
$where = "a.job_id = ?";
$params = [$job_id];

if (in_array($statusFilter, ['pending', 'accepted', 'rejected'])) {
    $where .= " AND a.status = ?";
    $params[] = $statusFilter;
}

$stmt = $pdo->prepare("
    SELECT a.*, u.full_name, u.email
    FROM applications a
    JOIN users u ON a.student_id = u.id
    WHERE $where
    ORDER BY a.applied_at DESC
");
$stmt->execute($params);
$applications = $stmt->fetchAll();

$csrf = generateCSRFToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <a href="dashboard.php" class="btn btn-outline-accent btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>

    <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
        <div>
            <h2 class="heading mb-1" style="font-size:1.3rem;"><i class="bi bi-people me-2"></i>Applications for: <?= htmlspecialchars($job['title']) ?></h2>
            <p style="color:var(--text-secondary);font-size:0.9rem;"><?= count($applications) ?> application(s) found</p>
        </div>
    </div>

    <!-- Status Filter -->
    <div class="filter-bar animate-in mb-3">
        <div class="d-flex gap-2 flex-wrap">
            <a href="?job_id=<?= $job_id ?>" class="btn <?= $statusFilter === '' ? 'btn-accent' : 'btn-outline-accent' ?> btn-sm">All</a>
            <a href="?job_id=<?= $job_id ?>&status=pending" class="btn <?= $statusFilter === 'pending' ? 'btn-accent' : 'btn-outline-accent' ?> btn-sm">Pending</a>
            <a href="?job_id=<?= $job_id ?>&status=accepted" class="btn <?= $statusFilter === 'accepted' ? 'btn-accent' : 'btn-outline-accent' ?> btn-sm">Accepted</a>
            <a href="?job_id=<?= $job_id ?>&status=rejected" class="btn <?= $statusFilter === 'rejected' ? 'btn-accent' : 'btn-outline-accent' ?> btn-sm">Rejected</a>
        </div>
    </div>

    <?php if (empty($applications)): ?>
        <div class="empty-state card-custom">
            <i class="bi bi-inbox"></i>
            <h5>No Applications</h5>
            <p>No applications found for this job listing.</p>
        </div>
    <?php else: ?>
        <div class="table-custom">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Applied At</th>
                            <th>Cover Note</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td class="fw-600"><?= htmlspecialchars($app['full_name']) ?></td>
                            <td><?= htmlspecialchars($app['email']) ?></td>
                            <td><?= date('M d, Y', strtotime($app['applied_at'])) ?></td>
                            <td>
                                <div class="cover-note-truncated" onclick="this.classList.toggle('expanded')" title="Click to expand">
                                    <?= htmlspecialchars($app['cover_note']) ?>
                                </div>
                            </td>
                            <td><span class="badge-status badge-<?= $app['status'] ?>"><?= ucfirst($app['status']) ?></span></td>
                            <td>
                                <?php if ($app['status'] === 'pending'): ?>
                                    <div class="d-flex gap-1">
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                            <input type="hidden" name="action" value="accepted">
                                            <button type="submit" class="btn btn-success-custom btn-sm" title="Accept"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                            <input type="hidden" name="action" value="rejected">
                                            <button type="submit" class="btn btn-danger-custom btn-sm" title="Reject"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="color:var(--text-secondary);font-size:0.85rem;">—</span>
                                <?php endif; ?>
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
