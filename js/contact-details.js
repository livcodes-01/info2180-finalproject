// js/contact-details.js
// Fills in the contact details page with AJAX (fetch), and handles the
function initContactDetailsPage() {
    const page = document.getElementById('contact-page');
    const contactID = Number(page.dataset.contactId);

    const nameEl      = document.getElementById('contact-name');
    const createdEl   = document.getElementById('contact-created');
    const updatedEl   = document.getElementById('contact-updated');
    const card        = document.getElementById('contact-card');
    const assignBtn   = document.getElementById('assign-btn');
    const switchBtn   = document.getElementById('switch-btn');
    const messageEl   = document.getElementById('contact-message');

    let notesStarted = false;

    loadContact();

    // Gets the contact from the server and puts each detail on the page.
    function loadContact() {
        fetch('api/get-contact.php?id=' + encodeURIComponent(contactID))
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (!result.success) {
                    nameEl.textContent = 'Contact not found';
                    showMessage(result.message, true);
                    return;
                }

                const c = result.contact;

                // textContent everywhere, so nothing typed into a contact can run as code.
                nameEl.textContent    = c.title + '. ' + c.firstname + ' ' + c.lastname;
                createdEl.textContent = 'Created on ' + c.created_at + ' by ' + c.created_by_name;
                updatedEl.textContent = 'Updated on ' + c.updated_at;

                document.getElementById('contact-email').textContent     = c.email;
                document.getElementById('contact-telephone').textContent = c.telephone || '-';
                document.getElementById('contact-company').textContent   = c.company;
                document.getElementById('contact-assigned').textContent  = c.assigned_name || 'Nobody';
                card.hidden = false;

                // "Assign to me" is greyed out if the contact is already yours.
                assignBtn.hidden = false;
                assignBtn.disabled = c.assigned_to_me;
                assignBtn.textContent = c.assigned_to_me ? 'Assigned to you' : 'Assign to me';

                // The switch button always offers the OTHER type.
                switchBtn.hidden = false;
                switchBtn.textContent = c.type === 'Sales Lead' ? 'Switch to Support' : 'Switch to Sales Lead';

                // Start the notes section once (Part 4).
                if (!notesStarted) {
                    initNotes(document.getElementById('notes-section'), contactID, c.firstname);
                    notesStarted = true;
                }
            })
            .catch(function () {
                nameEl.textContent = 'Could not load this contact';
                showMessage('Something went wrong. Please try again.', true);
            });
    }

    // Sends "assign" or "switch" to the server, then reloads the details.
    function updateContact(action, button) {
        const data = new FormData();
        data.append('id', contactID);
        data.append('action', action);

        button.disabled = true;

        fetch('api/update-contact.php', { method: 'POST', body: data })
            .then(function (response) { return response.json(); })
            .then(function (result) {
                showMessage(result.message, !result.success);
                if (result.success) {
                    loadContact(); // show the new type / assignee / updated date
                }
            })
            .catch(function () {
                showMessage('Could not update this contact. Please try again.', true);
            })
            .finally(function () {
                // loadContact() decides whether "Assign to me" stays disabled.
                if (button === switchBtn) {
                    button.disabled = false;
                }
            });
    }

    assignBtn.addEventListener('click', function () {
        updateContact('assign', assignBtn);
    });

    switchBtn.addEventListener('click', function () {
        updateContact('switch', switchBtn);
    });

    // When a note is added, notes.js tells us the contact's new "updated" date.
    document.addEventListener('noteadded', function (event) {
        updatedEl.textContent = 'Updated on ' + event.detail.updatedAt;
    });

    function showMessage(text, isError) {
        messageEl.textContent = text;
        messageEl.className = 'message ' + (isError ? 'error' : 'success');
        messageEl.hidden = false;
    }
}

document.addEventListener('DOMContentLoaded', initContactDetailsPage);