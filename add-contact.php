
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

    <title>Dolphin CRM - Add Contact</title>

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

        <h1>New Contact</h1>

        <p>Add a new contact to Dolphin CRM.</p>

        <div id="formMessage"></div>

        <form id="contactForm">

            <div class="form-grid">

                <div class="form-group">
                    <label for="title">Title</label>

                    <select name="title" id="title" required>
                        <option value="">Select Title</option>
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Ms">Ms</option>
                        <option value="Dr">Dr</option>
                        <option value="Prof">Prof</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="firstname">First Name</label>

                    <input
                        type="text"
                        name="firstname"
                        id="firstname"
                        required
                        maxlength="100">
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>

                    <input
                        type="text"
                        name="lastname"
                        id="lastname"
                        required
                        maxlength="100">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        required
                        maxlength="255">
                </div>

                <div class="form-group">
                    <label for="telephone">Telephone</label>

                    <input
                        type="tel"
                        name="telephone"
                        id="telephone"
                        required
                        maxlength="30">
                </div>

                <div class="form-group">
                    <label for="company">Company</label>

                    <input
                        type="text"
                        name="company"
                        id="company"
                        required
                        maxlength="255">
                </div>

                <div class="form-group">
                    <label for="type">Type</label>

                    <select name="type" id="type" required>
                        <option value="">Select Type</option>
                        <option value="Sales Lead">Sales Lead</option>
                        <option value="Support">Support</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="assigned_to">Assigned To</label>

                    <select
                        name="assigned_to"
                        id="assigned_to"
                        required>

                        <option value="">Loading users...</option>

                    </select>
                </div>

            </div>

            <button type="submit" class="add-button">
                Save Contact
            </button>

        </form>

        <p class="back-link">
            <a href="dashboard.php">Back to Dashboard</a>
        </p>

    </main>

</div>

<script src="js/contacts.js"></script>
<script src="js/app.js"></script>
</body>
</html>
