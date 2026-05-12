<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('employer');

$uid = $_SESSION['user_id'];
$job_id = intval($_GET['id'] ?? 0);

// Fetch job — only if owned by this employer
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND employer_id = ? AND is_deleted = 0");
$stmt->execute([$job_id, $uid]);
$job = $stmt->fetch();

if (!$job) {
    setFlash('error', 'Job not found or access denied.');
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old = [
    'title'       => $job['title'],
    'description' => $job['description'],
    'type'        => $job['type'],
    'location'    => $job['location'],
    'deadline'    => $job['deadline'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    } else {
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $type        = $_POST['type'] ?? '';
        $location    = trim($_POST['location'] ?? '');
        $deadline    = $_POST['deadline'] ?? '';

        $old = compact('title', 'description', 'type', 'location', 'deadline');

        if (empty($title) || strlen($title) > 200) $errors[] = 'Job title is required (max 200 chars).';
        if (strlen($description) < 100) $errors[] = 'Description must be at least 100 characters.';
        if (!in_array($type, ['part-time', 'internship', 'full-time'])) $errors[] = 'Invalid job type.';
        if (empty($location)) $errors[] = 'Location is required.';
        if (empty($deadline) || strtotime($deadline) < strtotime('today')) $errors[] = 'Deadline must be a future date.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE jobs SET title = ?, description = ?, type = ?, location = ?, deadline = ? WHERE id = ? AND employer_id = ?");
            $stmt->execute([$title, $description, $type, $location, $deadline, $job_id, $uid]);
            setFlash('success', 'Job updated successfully!');
            header('Location: dashboard.php');
            exit;
        }
    }
}

$csrf = generateCSRFToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3" style="max-width:720px;">
    <a href="dashboard.php" class="btn btn-outline-accent btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>

    <div class="card-custom animate-in">
        <div class="card-body">
            <h2 class="heading mb-1" style="font-size:1.4rem;"><i class="bi bi-pencil-square me-2"></i>Edit Job Listing</h2>
            <p style="color:var(--text-secondary);margin-bottom:1.5rem;">Update the details of your job listing.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3" style="font-size:0.9rem;">
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" id="editJobForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

                <div class="mb-3">
                    <label class="form-label-custom" for="title">Job Title</label>
                    <input type="text" class="form-control form-control-custom" id="title" name="title" maxlength="200" value="<?= htmlspecialchars($old['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom" for="description">Description</label>
                    <textarea class="form-control form-control-custom" id="description" name="description" rows="6" required><?= htmlspecialchars($old['description']) ?></textarea>
                    <div class="form-text" style="color:var(--text-secondary);font-size:0.8rem;">
                        <span id="descCount">0</span> characters (minimum 100)
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label-custom" for="type">Job Type</label>
                        <select class="form-select form-select-custom" id="type" name="type" required>
                            <option value="part-time" <?= $old['type'] === 'part-time' ? 'selected' : '' ?>>Part-time</option>
                            <option value="internship" <?= $old['type'] === 'internship' ? 'selected' : '' ?>>Internship</option>
                            <option value="full-time" <?= $old['type'] === 'full-time' ? 'selected' : '' ?>>Full-time</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label-custom" for="location">Location</label>
                        <input type="text" class="form-control form-control-custom" id="location" name="location" value="<?= htmlspecialchars($old['location']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label-custom" for="deadline">Application Deadline</label>
                        <input type="date" class="form-control form-control-custom" id="deadline" name="deadline" value="<?= htmlspecialchars($old['deadline']) ?>" min="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                    <a href="dashboard.php" class="btn btn-outline-accent">Cancel</a>
                </div>
            </form>

            <script>
            var desc = document.getElementById('description');
            var dc = document.getElementById('descCount');
            desc.addEventListener('input', function() { dc.textContent = this.value.length; });
            dc.textContent = desc.value.length;
            </script>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
