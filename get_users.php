<?php
/*
 * get_users.php  (Member 2)
 * Called by AJAX from users.php. Admin only. Returns all users as JSON.
 * Passwords are never sent.
 */
require_once 'auth.php';
require_once 'config/connect.php';

requireAdminJson();

$stmt = $pdo->query(
    'SELECT id, firstname, lastname, email, role, created_at
     FROM users
     ORDER BY created_at DESC'
);

sendJson(['success' => true, 'users' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
?>
