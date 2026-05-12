<?php
/**
 * Session Guard — Auth & Role Checker
 * Include at top of every protected page
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate a CSRF token and store in session
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate submitted CSRF token
 */
function validateCSRFToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Set a flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Require the user to be logged in with a specific role
 * @param string $role — 'student', 'employer', or 'admin'
 */
function requireRole($role) {
    // Not logged in at all
    if (!isset($_SESSION['user_id'])) {
        header('Location: /WE%20Project/auth/login.php');
        exit;
    }

    // Logged in but wrong role
    if ($_SESSION['role'] !== $role) {
        $dashboards = [
            'student'  => '/WE%20Project/student/dashboard.php',
            'employer' => '/WE%20Project/employer/dashboard.php',
            'admin'    => '/WE%20Project/admin/dashboard.php',
        ];
        $redirect = $dashboards[$_SESSION['role']] ?? '/WE%20Project/auth/login.php';
        header('Location: ' . $redirect);
        exit;
    }
}

/**
 * Require any authenticated user (any role)
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /WE%20Project/auth/login.php');
        exit;
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user role
 */
function currentRole() {
    return $_SESSION['role'] ?? null;
}
