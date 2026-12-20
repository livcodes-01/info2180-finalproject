<?php
require_once 'auth.php';

// Already logged in? Go straight to the dashboard.
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Login</title>
    <link rel="stylesheet" href="css/users.css">
</head>
<body class="login-page">
    <header class="top-bar">
        <span class="logo">&#128044; Dolphin CRM</span>
    </header>

    <main class="login-container">
        <form id="login-form" class="card" novalidate>
            <h1>Login</h1>

            <label for="email">Email address</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn">Login</button>

            <p id="login-message" class="message" role="alert"></p>
        </form>
    </main>

    <script src="js/users.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
