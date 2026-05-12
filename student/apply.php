<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

$uid = $_SESSION['user_id'];
$job_id = intval($_GET['job_id'] ?? 0);

if ($job_id <= 0) {
    setFlash('error', 'Invalid job selected.');
    header('Location: browse_jobs.php');
    exit;
}

// Fetch job details
$stmt = $pdo->prepare("SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.id = ? AND j.is_deleted = 0");
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    setFlash('error', 'Job not found.');
    header('Location: browse_jobs.php');
    exit;
}

// Check if expired
$expired = strtotime($job['deadline']) < strtotime('today');

// Check if already applied
$stmt = $pdo->prepare("SELECT id FROM applications WHERE job_id = ? AND student_id = ?");
$stmt->execute([$job_id, $uid]);
$alreadyApplied = $stmt->fetch();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$alreadyApplied && !$expired) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    } else {
        $cover_note = trim($_POST['cover_note'] ?? '');

        if (strlen($cover_note) < 50) $errors[] = 'Cover note must be at least 50 characters.';
        if (strlen($cover_note) > 1000) $errors[] = 'Cover note must not exceed 1000 characters.';

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO applications (job_id, student_id, cover_note) VALUES (?, ?, ?)");
                $stmt->execute([$job_id, $uid, $cover_note]);
                setFlash('success', 'Application submitted successfully!');
                header('Location: dashboard.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $errors[] = 'You have already applied for this position.';
                } else {
                    $errors[] = 'An error occurred. Please try again.';
                }
            }
        }
    }
}

$csrf = generateCSRFToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3" style="max-width:720px;">
    <a href="browse_jobs.php" class="btn btn-outline-accent btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back to Jobs</a>

    <div class="card-custom animate-in">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                <div>
                    <h2 class="heading mb-1" style="font-size:1.4rem;"><?= htmlspecialchars($job['title']) ?></h2>
                    <p class="mb-1" style="color:var(--accent);font-weight:500;"><i class="bi bi-building me-1"></i><?= htmlspecialchars($job['company_name'] ?? 'Unknown') ?></p>
                </div>
                <span class="badge-status badge-<?= $job['type'] ?>"><?= ucfirst($job['type']) ?></span>
            </div>

            <div class="row mb-3" style="font-size:0.9rem;color:var(--text-secondary);">
                <div class="col-auto"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']) ?></div>
                <div class="col-auto"><i class="bi bi-calendar3 me-1"></i>Deadline: <?= date('M d, Y', strtotime($job['deadline'])) ?></div>
            </div>

            <hr style="border-color:var(--border);">
            <h5 class="heading" style="font-size:1rem;">Job Description</h5>
            <p style="color:var(--text-secondary);line-height:1.7;white-space:pre-line;"><?= htmlspecialchars($job['description']) ?></p>
            <hr style="border-color:var(--border);">

            <?php if ($expired): ?>
                <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>This job listing has expired. Applications are no longer accepted.</div>
            <?php elseif ($alreadyApplied): ?>
                <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>You have already applied for this position.</div>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3" style="font-size:0.9rem;">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <h5 class="heading" style="font-size:1rem;">Apply for this Position</h5>
                <form method="POST" id="applyForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <div class="mb-3">
                        <label class="form-label-custom" for="cover_note">Cover Note</label>
                        <textarea class="form-control form-control-custom" id="cover_note" name="cover_note" rows="5" minlength="50" maxlength="1000" required placeholder="Tell the employer why you're a great fit (50-1000 characters)..."><?= htmlspecialchars($_POST['cover_note'] ?? '') ?></textarea>
                        <div class="form-text" style="color:var(--text-secondary);font-size:0.8rem;">
                            <span id="charCount">0</span> / 1000 characters (minimum 50)
                        </div>
                    </div>
                    <button type="submit" class="btn btn-accent"><i class="bi bi-send me-1"></i>Submit Application</button>
                </form>

                <script>
                var ta = document.getElementById('cover_note');
                var cc = document.getElementById('charCount');
                ta.addEventListener('input', function() { cc.textContent = this.value.length; });
                cc.textContent = ta.value.length;

                document.getElementById('applyForm').addEventListener('submit', function(e) {
                    if (ta.value.trim().length < 50) { e.preventDefault(); alert('Cover note must be at least 50 characters.'); }
                });
                </script>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
