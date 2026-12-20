<?php
// index.php
// sends you to the dashboard if you're logged in, or to the login page if you're not.

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
