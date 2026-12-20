const NOTES_PATH = 'notes/';

function initNotes(container, contactID, contactFirstName) {
    contactID = Number(contactID);

    container.innerHTML = `
        <section class="notes-card">
            <h3 class="notes-heading">Notes</h3>
            <div class="notes-list">
                <p class="notes-empty">Loading notes...</p>
            </div>
            <form class="notes-form" novalidate>
                <label class="notes-label" for="note-comment-${contactID}"></label>
                <textarea id="note-comment-${contactID}" class="notes-textarea" name="comment"
                          rows="4" maxlength="2000" placeholder="Enter details here"></textarea>
                <div class="notes-form-footer">
                    <p class="notes-feedback" role="status"></p>
                    <button type="submit" class="notes-button">Add Note</button>
                </div>
            </form>
        </section>`;

    const list = container.querySelector('.notes-list');
    const form = container.querySelector('.notes-form');
    const textarea = container.querySelector('.notes-textarea');
    const button = container.querySelector('.notes-button');
    const feedback = container.querySelector('.notes-feedback');

    // textContent a name can never be treated as HTML.
    container.querySelector('.notes-label').textContent = 'Add a note about ' + contactFirstName;

    // 2. Load the notes that already exist.
    loadNotes(contactID, list);

    // 3. Save a new note when the form is submitted.
    form.addEventListener('submit', function (event) {
        event.preventDefault(); 

        const comment = textarea.value.trim();
        if (comment === '') {
            showFeedback(feedback, 'Please type a note before saving.', true);
            textarea.focus();
            return;
        }

        const data = new FormData();
        data.append('contactID', contactID);
        data.append('comment', comment);

        button.disabled = true; 
        showFeedback(feedback, 'Saving...', false);

        fetch(NOTES_PATH + 'add_note.php', { method: 'POST', body: data })
            .then(readJSON)
            .then(function (result) {
                if (!result.success) {
                    showFeedback(feedback, result.message, true);
                    return;
                }
                
                const empty = list.querySelector('.notes-empty');
                if (empty) {
                    empty.remove();
                }
                list.appendChild(buildNote(result.note));

                textarea.value = '';
                showFeedback(feedback, result.message, false);

                document.dispatchEvent(new CustomEvent('noteadded', {
                    detail: { contactID: contactID, updatedAt: result.contact_updated_at }
                }));
            })
            .catch(function () {
                showFeedback(feedback, 'Could not save the note. Please try again.', true);
            })
            .finally(function () {
                button.disabled = false;
            });
    });
}

function loadNotes(contactID, list) {
    fetch(NOTES_PATH + 'get_notes.php?contactID=' + encodeURIComponent(contactID))
        .then(readJSON)
        .then(function (result) {
            list.innerHTML = '';

            if (!result.success) {
                list.appendChild(buildMessage(result.message, 'notes-error'));
                return;
            }
            if (result.notes.length === 0) {
                list.appendChild(buildMessage('No notes yet for this contact.', 'notes-empty'));
                return;
            }
            result.notes.forEach(function (note) {
                list.appendChild(buildNote(note));
            });
        })
        .catch(function () {
            list.innerHTML = '';
            list.appendChild(buildMessage('Could not load notes. Please try again.', 'notes-error'));
        });
}

// Turns one note into HTML: the author's name, the comment, then the date.
function buildNote(note) {
    const item = document.createElement('article');
    item.className = 'note';

    const author = document.createElement('h4');
    author.className = 'note-author';
    author.textContent = note.author;

    const comment = document.createElement('p');
    comment.className = 'note-comment';
    comment.textContent = note.comment;

    const date = document.createElement('p');
    date.className = 'note-date';
    date.textContent = note.created_at;

    item.append(author, comment, date);
    return item;
}

function buildMessage(text, className) {
    const p = document.createElement('p');
    p.className = className;
    p.textContent = text;
    return p;
}

function showFeedback(element, text, isError) {
    element.textContent = text;
    element.classList.toggle('notes-feedback-error', isError);
}

// If PHP crashed and sent something else, this throws and the .catch() shows a message.
function readJSON(response) {
    return response.json();
} 