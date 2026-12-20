<?php
/*
 * add_user_process.php  (Member 2)
 * Called by AJAX from add_user.php. Admin only. Returns JSON.
 */
require_once 'auth.php';
require_once 'config/connect.php';

requireAdminJson();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(['success' => false, 'message' => 'Invalid request.'], 405);
}

// Sanitize: trim spaces and strip any HTML tags.
$firstname = strip_tags(trim($_POST['firstname'] ?? ''));
$lastname  = strip_tags(trim($_POST['lastname'] ?? ''));
$email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password  = $_POST['password'] ?? '';
$role      = trim($_POST['role'] ?? '');

$errors = [];

// Names: letters, spaces, apostrophes and hyphens only.
$namePattern = "/^[A-Za-z][A-Za-z '\-]{0,99}$/";

if ($firstname === '') {
    $errors[] = 'First name is required.';
} elseif (!preg_match($namePattern, $firstname)) {
    $errors[] = 'First name can only contain letters, spaces, apostrophes and hyphens.';
}

if ($lastname === '') {
    $errors[] = 'Last name is required.';
} elseif (!preg_match($namePattern, $lastname)) {
    $errors[] = 'Last name can only contain letters, spaces, apostrophes and hyphens.';
}

if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Password: at least one number, one letter, one capital letter, 8+ characters.
$passwordPattern = '/^(?=.*\d)(?=.*[A-Za-z])(?=.*[A-Z]).{8,}$/';
if (!preg_match($passwordPattern, $password)) {
    $errors[] = 'Password must be at least 8 characters and include a number, a letter and a capital letter.';
}

if ($role !== 'Admin' && $role !== 'Member') {
    $errors[] = 'Role must be Admin or Member.';
}

// Email must not already be used.
if (empty($errors)) {
    $check = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $check->execute([':email' => $email]);
    if ($check->fetch()) {
        $errors[] = 'A user with that email already exists.';
    }
}

if (!empty($errors)) {
    sendJson(['success' => false, 'errors' => $errors]);
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (firstname, lastname, password, email, role, created_at)
     VALUES (:firstname, :lastname, :password, :email, :role, NOW())'
);

$saved = $stmt->execute([
    ':firstname' => $firstname,
    ':lastname'  => $lastname,
    ':password'  => $hashedPassword,
    ':email'     => $email,
    ':role'      => $role,
]);

if ($saved) {
    sendJson(['success' => true, 'message' => "User $firstname $lastname was added successfully."]);
} else {
    sendJson(['success' => false, 'errors' => ['Something went wrong. The user was not saved.']], 500);
}
?>
