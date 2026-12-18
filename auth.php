<?php
/*
 * auth.php  (Member 2)
 * Shared login / role checks. Every other member can include this file
 * at the top of their pages:  require_once 'auth.php';
 *
 * Session keys set at login:
 *   $_SESSION['user_id']   - logged-in user's id (used by the Notes part)
 *   $_SESSION['firstname'] - first name
 *   $_SESSION['lastname']  - last name
 *   $_SESSION['role']      - 'Admin' or 'Member'
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

/* For normal pages: send the visitor to the login page if not logged in. */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/* For admin-only pages: Members are sent back to the dashboard. */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php');
        exit();
    }
}

/* For PHP files called by AJAX: answer with JSON instead of redirecting. */
function sendJson($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

function requireLoginJson() {
    if (!isLoggedIn()) {
        sendJson(['success' => false, 'message' => 'You must be logged in.'], 401);
    }
}

function requireAdminJson() {
    requireLoginJson();
    if (!isAdmin()) {
        sendJson(['success' => false, 'message' => 'Only an Admin can do this.'], 403);
    }
}
?>
