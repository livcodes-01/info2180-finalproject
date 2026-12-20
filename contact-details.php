<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// The contact id must be a whole number. If it isn't, go back to the dashboard.
$contactID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$contactID) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Contact Details</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/contact-details.css">
    <link rel="stylesheet" href="notes/notes.css">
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

    <!-- data-contact-id tells the JavaScript which contact to load -->
    <main class="main-content" id="contact-page" data-contact-id="<?= $contactID ?>">

        <div class="contact-header">
            <div class="contact-heading">
                <h1 id="contact-name">Loading contact...</h1>
                <p id="contact-created" class="contact-meta"></p>
                <p id="contact-updated" class="contact-meta"></p>
            </div>

            <div class="contact-actions">
                <button type="button" id="assign-btn" class="action-btn assign-btn" hidden>Assign to me</button>
                <button type="button" id="switch-btn" class="action-btn switch-btn" hidden></button>
            </div>
        </div>

        <p id="contact-message" class="message" role="status" hidden></p>

        <div class="contact-card" id="contact-card" hidden>
            <div class="contact-field">
                <span class="field-label">Email</span>
                <span id="contact-email"></span>
            </div>
            <div class="contact-field">
                <span class="field-label">Telephone</span>
                <span id="contact-telephone"></span>
            </div>
            <div class="contact-field">
                <span class="field-label">Company</span>
                <span id="contact-company"></span>
            </div>
            <div class="contact-field">
                <span class="field-label">Assigned To</span>
                <span id="contact-assigned"></span>
            </div>
        </div>

        <!-- The notes section (Part 4) is built inside this box by notes/notes.js -->
        <div id="notes-section"></div>

        <p class="back-link"><a href="dashboard.php">Back to Dashboard</a></p>
    </main>

</div>

<script src="notes/notes.js"></script>
<script src="js/contact-details.js"></script>
<script src="js/app.js"></script>
</body>
</html>