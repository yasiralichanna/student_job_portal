<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('employer');

$uid = $_SESSION['user_id'];
$job_id = intval($_GET['id'] ?? 0);

if ($job_id <= 0) {
    setFlash('error', 'Invalid job.');
    header('Location: dashboard.php');
    exit;
}

// Soft delete — only if owned by this employer
$stmt = $pdo->prepare("UPDATE jobs SET is_deleted = 1 WHERE id = ? AND employer_id = ?");
$stmt->execute([$job_id, $uid]);

if ($stmt->rowCount() > 0) {
    setFlash('success', 'Job listing deleted successfully.');
} else {
    setFlash('error', 'Job not found or access denied.');
}

header('Location: dashboard.php');
exit;
