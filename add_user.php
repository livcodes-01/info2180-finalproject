<?php
require_once 'auth.php';
requireAdmin();   // Only Admins can open this page.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - New User</title>
    <link rel="stylesheet" href="css/users.css">
</head>
<body>
    <header class="top-bar">
        <span class="logo">&#128044; Dolphin CRM</span>
    </header>

    <div class="layout">
        <nav class="sidebar">
            <a href="dashboard.php">Home</a>
            <a href="add-contact.php">New Contact</a>
            <a href="users.php">Users</a>
            <a href="logout.php">Logout</a>
        </nav>

        <main class="content">
            <h1>New User</h1>

            <form id="add-user-form" class="card" novalidate>
                <div class="row">
                    <div class="field">
                        <label for="firstname">First Name</label>
                        <input type="text" id="firstname" name="firstname" required>
                    </div>
                    <div class="field">
                        <label for="lastname">Last Name</label>
                        <input type="text" id="lastname" name="lastname" required>
                    </div>
                </div>

                <div class="row">
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <small>At least 8 characters, with a number, a letter and a capital letter.</small>
                    </div>
                </div>

                <div class="row">
                    <div class="field">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="Member">Member</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn save-btn">Save</button>
                <ul id="add-user-message" class="message" role="alert"></ul>
            </form>
        </main>
    </div>

    <script src="js/users.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
