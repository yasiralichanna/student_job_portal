<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

// Handle ban/unban
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid form submission.');
    } else {
        $target_id = intval($_POST['user_id'] ?? 0);
        $action = $_POST['action'];

        // Cannot ban admins
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$target_id]);
        $target = $stmt->fetch();

        if ($target && $target['role'] !== 'admin') {
            $banned = ($action === 'ban') ? 1 : 0;
            $stmt = $pdo->prepare("UPDATE users SET is_banned = ? WHERE id = ?");
            $stmt->execute([$banned, $target_id]);
            setFlash('success', 'User ' . ($banned ? 'banned' : 'unbanned') . ' successfully.');
        } else {
            setFlash('error', 'Cannot modify admin accounts.');
        }
    }
    header('Location: manage_users.php' . (isset($_GET['role']) ? '?role=' . $_GET['role'] : '') . (isset($_GET['search']) ? (isset($_GET['role']) ? '&' : '?') . 'search=' . urlencode($_GET['search']) : ''));
    exit;
}

// Filters
$roleFilter = $_GET['role'] ?? '';
$search = trim($_GET['search'] ?? '');

$where = ["role != 'admin'"];
$params = [];

if (in_array($roleFilter, ['student', 'employer'])) {
    $where[] = "role = ?";
    $params[] = $roleFilter;
}
if ($search !== '') {
    $where[] = "(full_name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql = "SELECT * FROM users WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$csrf = generateCSRFToken();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-3">
    <h2 class="section-title"><i class="bi bi-people me-2"></i>Manage Users</h2>

    <!-- Filters -->
    <div class="filter-bar animate-in">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label-custom" for="search">Search</label>
                <input type="text" class="form-control form-control-custom" id="search" name="search" placeholder="Name or email..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label-custom" for="role">Role</label>
                <select class="form-select form-select-custom" id="role" name="role">
                    <option value="">All Roles</option>
                    <option value="student" <?= $roleFilter === 'student' ? 'selected' : '' ?>>Students</option>
                    <option value="employer" <?= $roleFilter === 'employer' ? 'selected' : '' ?>>Employers</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>

    <?php if (empty($users)): ?>
        <div class="empty-state card-custom">
            <i class="bi bi-people"></i>
            <h5>No Users Found</h5>
            <p>No users match the current filters.</p>
        </div>
    <?php else: ?>
        <div class="table-custom">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="fw-600"><?= htmlspecialchars($u['full_name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge-status badge-<?= $u['role'] === 'student' ? 'internship' : 'part-time' ?>"><?= ucfirst($u['role']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if ($u['is_banned']): ?>
                                    <span class="badge-status badge-banned">Banned</span>
                                <?php else: ?>
                                    <span class="badge-status badge-active">Active</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <?php if ($u['is_banned']): ?>
                                        <input type="hidden" name="action" value="unban">
                                        <button type="submit" class="btn btn-success-custom btn-sm"><i class="bi bi-unlock me-1"></i>Unban</button>
                                    <?php else: ?>
                                        <input type="hidden" name="action" value="ban">
                                        <button type="submit" class="btn btn-danger-custom btn-sm" onclick="return confirm('Ban this user?');"><i class="bi bi-lock me-1"></i>Ban</button>
                                    <?php endif; ?>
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
