<?php
require_once 'auth.php';
requireAdmin();   // Only Admins can view the list of users.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Users</title>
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
            <div class="page-header">
                <h1>Users</h1>
                <a href="add_user.php" class="btn">+ Add User</a>
            </div>

            <div class="card">
                <table id="users-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="4">Loading users...</td></tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="js/users.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
