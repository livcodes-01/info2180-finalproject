<?php
/*
 * login_process.php  (Member 2)
 * Called by AJAX from login.php. Returns JSON.
 */
require_once 'auth.php';
require_once 'config/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(['success' => false, 'message' => 'Invalid request.'], 405);
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    sendJson(['success' => false, 'message' => 'Please enter your email and password.']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJson(['success' => false, 'message' => 'Please enter a valid email address.']);
}

// Prepared statement protects against SQL injection.
$stmt = $pdo->prepare(
    'SELECT id, firstname, lastname, password, role FROM users WHERE email = :email'
);
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Same message for wrong email or wrong password, so attackers can't tell which.
if (!$user || !password_verify($password, $user['password'])) {
    sendJson(['success' => false, 'message' => 'Invalid email or password.']);
}

// New session id after login (prevents session fixation).
session_regenerate_id(true);

$_SESSION['user_id']   = (int) $user['id'];
$_SESSION['firstname'] = $user['firstname'];
$_SESSION['lastname']  = $user['lastname'];
$_SESSION['role']      = $user['role'];

sendJson(['success' => true, 'redirect' => 'dashboard.php']);
?>
