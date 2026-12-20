/*
 * users.js  (Member 2)
 * AJAX (Fetch API) for: login, add user, list users.
 * Each part only runs if its form/table is on the current page.
 */

function initUsersPage() {
    initLogin();
    initAddUser();
    initUsersList();
}

document.addEventListener('DOMContentLoaded', initUsersPage);

/* ---------- Login ---------- */
function initLogin() {
    const form = document.getElementById('login-form');
    if (!form) return;

    const message = document.getElementById('login-message');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();   // stop the normal page refresh
        message.textContent = '';
        message.className = 'message';

        const email = form.email.value.trim();
        const password = form.password.value;

        if (email === '' || password === '') {
            showMessage(message, 'Please enter your email and password.', false);
            return;
        }

        try {
            const response = await fetch('login_process.php', {
                method: 'POST',
                body: new FormData(form)
            });
            const result = await response.json();

            if (result.success) {
            // Load the dashboard without a refresh (js/app.js), or normally if app.js is missing.
                if (typeof navigateTo === 'function') {
                    navigateTo(result.redirect);
                } else {
                    window.location.href = result.redirect;
                }
            } else {
                showMessage(message, result.message, false);
            }
        } catch (error) {
            showMessage(message, 'Could not reach the server. Please try again.', false);
        }
    });
}

/* ---------- Add User ---------- */
function initAddUser() {
    const form = document.getElementById('add-user-form');
    if (!form) return;

    const messageList = document.getElementById('add-user-message');
    const passwordPattern = /^(?=.*\d)(?=.*[A-Za-z])(?=.*[A-Z]).{8,}$/;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        messageList.innerHTML = '';

        // Quick checks in the browser (PHP checks everything again).
        const errors = [];
        if (form.firstname.value.trim() === '') errors.push('First name is required.');
        if (form.lastname.value.trim() === '') errors.push('Last name is required.');
        if (form.email.value.trim() === '') errors.push('Email is required.');
        if (!passwordPattern.test(form.password.value)) {
            errors.push('Password must be at least 8 characters and include a number, a letter and a capital letter.');
        }

        if (errors.length > 0) {
            showList(messageList, errors, false);
            return;
        }

        try {
            const response = await fetch('add_user_process.php', {
                method: 'POST',
                body: new FormData(form)
            });
            const result = await response.json();

            if (result.success) {
                showList(messageList, [result.message], true);
                form.reset();
            } else {
                showList(messageList, result.errors || [result.message], false);
            }
        } catch (error) {
            showList(messageList, ['Could not reach the server. Please try again.'], false);
        }
    });
}

/* ---------- Users List ---------- */
async function initUsersList() {
    const table = document.getElementById('users-table');
    if (!table) return;

    const tbody = table.querySelector('tbody');

    try {
        const response = await fetch('get_users.php');
        const result = await response.json();

        tbody.innerHTML = '';

        if (!result.success) {
            addSingleRow(tbody, result.message);
            return;
        }

        if (result.users.length === 0) {
            addSingleRow(tbody, 'No users found.');
            return;
        }

        result.users.forEach(function (user) {
            const row = document.createElement('tr');
            // textContent escapes the data, so it can't inject HTML.
            addCell(row, user.firstname + ' ' + user.lastname, 'bold');
            addCell(row, user.email);
            addCell(row, user.role);
            addCell(row, formatDate(user.created_at));
            tbody.appendChild(row);
        });
    } catch (error) {
        tbody.innerHTML = '';
        addSingleRow(tbody, 'Could not load users.');
    }
}

/* ---------- Helpers ---------- */
function showMessage(element, text, isSuccess) {
    element.textContent = text;
    element.className = 'message ' + (isSuccess ? 'success' : 'error');
}

function showList(list, items, isSuccess) {
    list.innerHTML = '';
    list.className = 'message ' + (isSuccess ? 'success' : 'error');
    items.forEach(function (text) {
        const li = document.createElement('li');
        li.textContent = text;
        list.appendChild(li);
    });
}

function addCell(row, text, className) {
    const cell = document.createElement('td');
    cell.textContent = text;
    if (className) cell.className = className;
    row.appendChild(cell);
}

function addSingleRow(tbody, text) {
    const row = document.createElement('tr');
    const cell = document.createElement('td');
    cell.colSpan = 4;
    cell.textContent = text;
    row.appendChild(cell);
    tbody.appendChild(row);
}

// "2026-12-18 14:05:00" -> "2026-12-18 14:05"
function formatDate(value) {
    return value ? value.substring(0, 16) : '';
}
