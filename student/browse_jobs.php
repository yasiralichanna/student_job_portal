<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

// Get filter parameters
$search   = trim($_GET['search'] ?? '');
$type     = $_GET['type'] ?? '';
$location = trim($_GET['location'] ?? '');

// Build query
$where = ["j.is_deleted = 0", "j.deadline >= CURDATE()"];
$params = [];

if ($search !== '') {
    $where[] = "(j.title LIKE ? OR j.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($type !== '' && in_array($type, ['part-time', 'internship', 'full-time'])) {
    $where[] = "j.type = ?";
    $params[] = $type;
}
if ($location !== '') {
    $where[] = "j.location LIKE ?";
    $params[] = "%$location%";
}

$sql = "SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.employer_id = u.id WHERE " . implode(' AND ', $where) . " ORDER BY j.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <h2 class="section-title"><i class="bi bi-search me-2"></i>Browse Jobs</h2>

    <!-- Filter Bar -->
    <div class="filter-bar animate-in">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label-custom" for="search">Search</label>
                <input type="text" class="form-control form-control-custom" id="search" name="search" placeholder="Job title or keyword..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-custom" for="type">Job Type</label>
                <select class="form-select form-select-custom" id="type" name="type">
                    <option value="">All Types</option>
                    <option value="part-time" <?= $type === 'part-time' ? 'selected' : '' ?>>Part-time</option>
                    <option value="internship" <?= $type === 'internship' ? 'selected' : '' ?>>Internship</option>
                    <option value="full-time" <?= $type === 'full-time' ? 'selected' : '' ?>>Full-time</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-custom" for="location">Location</label>
                <input type="text" class="form-control form-control-custom" id="location" name="location" placeholder="City or remote..." value="<?= htmlspecialchars($location) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>

    <!-- Job Cards Grid -->
    <?php if (empty($jobs)): ?>
        <div class="empty-state card-custom">
            <i class="bi bi-briefcase"></i>
            <h5>No Jobs Found</h5>
            <p>Try adjusting your search filters or check back later for new listings.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($jobs as $job): ?>
            <div class="col-md-6 col-lg-4">
                <div class="job-card animate-in">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge-status badge-<?= $job['type'] ?>"><?= ucfirst($job['type']) ?></span>
                        <small style="color:var(--text-secondary);"><i class="bi bi-calendar3 me-1"></i><?= date('M d', strtotime($job['deadline'])) ?></small>
                    </div>
                    <div class="job-title"><?= htmlspecialchars($job['title']) ?></div>
                    <div class="job-company"><i class="bi bi-building me-1"></i><?= htmlspecialchars($job['company_name'] ?? 'Unknown') ?></div>
                    <div class="job-meta"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']) ?></div>
                    <div class="job-meta mt-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        <?= htmlspecialchars(substr($job['description'], 0, 120)) ?>...
                    </div>
                    <div class="job-actions">
                        <a href="apply.php?job_id=<?= $job['id'] ?>" class="btn btn-accent btn-sm w-100">
                            <i class="bi bi-send me-1"></i>Apply Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
