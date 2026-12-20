
// ======================================
// DOLPHIN CRM - CONTACT MANAGEMENT
// ======================================

function initContactsPage() {

    // ==================================
    // DASHBOARD: RETRIEVE CONTACTS
    // ==================================

    const contactsTable = document.getElementById("contactsTable");

    function loadContacts(filter = "all") {

        if (!contactsTable) return;

        fetch(`api/get-contacts.php?filter=${encodeURIComponent(filter)}`)

            .then(response => {
                if (!response.ok) {
                    throw new Error("Unable to retrieve contacts.");
                }

                return response.json();
            })

            .then(data => {

                if (!data.success) {
                    throw new Error(data.message);
                }

                contactsTable.replaceChildren();

                if (data.contacts.length === 0) {

                    const row = document.createElement("tr");
                    const cell = document.createElement("td");

                    cell.colSpan = 5;
                    cell.textContent = "No contacts found.";

                    row.appendChild(cell);
                    contactsTable.appendChild(row);

                    return;
                }

                data.contacts.forEach(contact => {

                    const row = document.createElement("tr");

                    const name = document.createElement("td");

                    name.textContent =
                        `${contact.title} ${contact.firstname} ${contact.lastname}`;

                    const email = document.createElement("td");
                    email.textContent = contact.email;

                    const company = document.createElement("td");
                    company.textContent = contact.company;

                    const type = document.createElement("td");
                    type.textContent = contact.type;

                    const action = document.createElement("td");

                    const viewLink = document.createElement("a");

                    viewLink.textContent = "View";

                    viewLink.href =
                        `contact-details.php?id=${encodeURIComponent(contact.id)}`;

                    action.appendChild(viewLink);

                    row.appendChild(name);
                    row.appendChild(email);
                    row.appendChild(company);
                    row.appendChild(type);
                    row.appendChild(action);

                    contactsTable.appendChild(row);

                });

            })

            .catch(error => {

                contactsTable.replaceChildren();

                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 5;
                cell.textContent = error.message;

                row.appendChild(cell);
                contactsTable.appendChild(row);

            });
    }

    // Load contacts when dashboard opens.

    if (contactsTable) {

        loadContacts();

        const filterButtons =
            document.querySelectorAll(".filter-btn");

        filterButtons.forEach(button => {

            button.addEventListener("click", function () {

                filterButtons.forEach(btn => {
                    btn.classList.remove("active");
                });

                this.classList.add("active");

                loadContacts(this.dataset.filter);

            });

        });
    }


    // ==================================
    // ADD CONTACT: LOAD USERS
    // ==================================

    const assignedDropdown =
        document.getElementById("assigned_to");

    function loadUsers() {

        if (!assignedDropdown) return;

        fetch("api/get-users.php")

            .then(response => {
                if (!response.ok) {
                    throw new Error("Unable to retrieve users.");
                }

                return response.json();
            })

            .then(data => {

                if (!data.success) {
                    throw new Error(data.message);
                }

                assignedDropdown.replaceChildren();

                const defaultOption =
                    document.createElement("option");

                defaultOption.value = "";
                defaultOption.textContent = "Select a user";

                assignedDropdown.appendChild(defaultOption);

                data.users.forEach(user => {

                    const option =
                        document.createElement("option");

                    option.value = user.id;

                    option.textContent =
                        `${user.firstname} ${user.lastname}`;

                    assignedDropdown.appendChild(option);

                });

            })

            .catch(error => {

                assignedDropdown.replaceChildren();

                const option =
                    document.createElement("option");

                option.value = "";
                option.textContent = error.message;

                assignedDropdown.appendChild(option);

            });
    }

    if (assignedDropdown) {
        loadUsers();
    }


    // ==================================
    // ADD CONTACT: SAVE USING AJAX
    // ==================================

    const contactForm =
        document.getElementById("contactForm");

    const formMessage =
        document.getElementById("formMessage");

    if (contactForm) {

        contactForm.addEventListener("submit", function (event) {

            event.preventDefault();

            const formData = new FormData(contactForm);

            const submitButton =
                contactForm.querySelector('button[type="submit"]');

            submitButton.disabled = true;

            formMessage.textContent = "Saving contact...";
            formMessage.className = "message";

            fetch("api/save-contact.php", {

                method: "POST",
                body: formData

            })

            .then(async response => {

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || "Unable to save contact.");
                }

                return data;

            })

            .then(data => {

                if (data.success) {

                    formMessage.textContent = data.message;
                    formMessage.className = "message success";

                    contactForm.reset();

                } else {

                    formMessage.textContent = data.message;
                    formMessage.className = "message error";

                }

            })

            .catch(error => {

                formMessage.textContent = error.message;
                formMessage.className = "message error";

            })

            .finally(() => {

                submitButton.disabled = false;

            });

        });
    }

}
document.addEventListener("DOMContentLoaded", initContactsPage);
