
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<header class="navbar">
    <h2>&#128044; Dolphin CRM</h2>
</header>

<div class="layout">

    <aside class="sidebar">
        <a href="dashboard.php">Home</a>
        <a href="add-contact.php">New Contact</a>
        <a href="users.php">Users</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="main-content">

        <div class="page-header">
            <h1>Dashboard</h1>

            <a href="add-contact.php" class="add-button">
                + Add Contact
            </a>
        </div>

        <div class="filters">

            <button class="filter-btn active" data-filter="all">
                All Contacts
            </button>

            <button class="filter-btn" data-filter="Sales Lead">
                Sales Leads
            </button>

            <button class="filter-btn" data-filter="Support">
                Support
            </button>

            <button class="filter-btn" data-filter="assigned">
                Assigned to me
            </button>

        </div>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="contactsTable">
                    <tr>
                        <td colspan="5">Loading contacts...</td>
                    </tr>
                </tbody>
            </table>

        </div>

    </main>

</div>

<script src="js/contacts.js"></script>
<script src="js/app.js"></script>
</body>
</html>
