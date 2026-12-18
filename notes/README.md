# Notes Management – Dolphin CRM

## Overview

The Notes Management module allows authenticated users to view
and add notes associated with a contact.

Notes are retrieved and submitted asynchronously using AJAX,
without requiring a full page refresh.

## Files

| File | Description |
|---|---|
| add_note.php | Validates and saves new notes. |
| get_notes.php | Retrieves notes for a specific contact. |
| notes.js | Handles the notes interface and AJAX requests. |
| notes.css | Provides styling for the notes section. |

## Features

- Display existing notes for a contact.
- Add new notes without refreshing the page.
- Display the author's name.
- Display the date and time a note was created.
- Automatically update the contact's updated_at timestamp.
- Validate empty and whitespace-only notes.
- Limit notes to 2000 characters.
- Require user authentication.
- Use prepared SQL statements.
- Sanitize HTML input.

## Database Requirements

The module uses the dolphin_crm database and requires
the following tables:

- users
- contacts
- notes

The database connection is provided by config/connect.php.

## Authentication Integration

The authentication module must start a PHP session and store
the authenticated user's ID using:

```php
$_SESSION['user_id']
```

The user ID must correspond to an existing record in the
users table.

Unauthenticated requests are rejected.

## Contact Details Integration

Include the notes stylesheet:

```html
<link rel="stylesheet" href="notes/notes.css">
```

Create a container where the notes section should appear:

```html
<div id="notes-container"></div>
```

Include the JavaScript file:

```html
<script src="notes/notes.js"></script>
```

Initialize the notes module after the contact details
and container have been loaded:

```javascript
initNotes(
    document.getElementById('notes-container'),
    contactID,
    contactFirstName
);
```

Replace contactID and contactFirstName with the actual
contact information.

These paths assume the main page is located in the project
root directory. Adjust paths if the page is located elsewhere.

## Contact Timestamp Integration

When a note is successfully added, the module dispatches
a custom event called noteadded.

The contact details page can listen for this event:

```javascript
document.addEventListener('noteadded', function (event) {
    const updatedElement = document.getElementById('updated-at');

    if (updatedElement) {
        updatedElement.textContent = event.detail.updatedAt;
    }
});
```

The event also provides event.detail.contactID, which can
be used to verify that the correct contact is being updated.

## Local Testing Environment

- macOS
- MAMP
- Apache port: 8888
- MySQL port: 8889
- PHP 8.3
- MySQL 8.0
- Visual Studio Code

## Testing Results

| Test | Result |
|---|---|
| Display notes interface | Passed |
| Retrieve existing notes | Passed |
| Add new notes | Passed |
| AJAX submission | Passed |
| Database persistence | Passed |
| Retrieve notes after refresh | Passed |
| Contact timestamp update | Passed |
| Empty note validation | Passed |
| Whitespace validation | Passed |
| Special character handling | Passed |
| HTML input sanitization | Passed |
| Unauthenticated retrieval | Passed |

Testing was performed using a temporary local contact
and a simulated authenticated user.

## Integration Status

The Notes Management module has passed independent local
functionality and basic validation testing.

Final integration with the authentication module and
contact details page is still required.

Comprehensive security testing remains outstanding.

## Development Notes

Temporary testing files, simulated authentication and
machine-specific database credentials must not be committed
to the shared repository.