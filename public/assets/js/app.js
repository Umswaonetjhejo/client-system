// ===============================
// SAFE JSON PARSER
// ===============================
function safeParse(response) {
    if (typeof response === "object") return response;

    try {
        return JSON.parse(response);
    } catch (e) {
        console.log("Invalid JSON Response:", response);
        return {
            status: "error",
            message: "Invalid server response"
        };
    }
}

// ===============================
// NOTIFICATION SYSTEM
// ===============================
function showNotification(message, type = 'info', duration = 5000) {
    const container = $('#notificationsContainer');
    
    const notificationHTML = `
        <div class="notification-toast ${type}">
            <div class="notification-icon"></div>
            <div class="notification-message">${message}</div>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    const notification = $(notificationHTML);
    container.append(notification);
    
    notification.find('.notification-close').click(function() {
        notification.fadeOut(200, function() {
            notification.remove();
        });
    });
    
    if (duration > 0) {
        setTimeout(function() {
            notification.fadeOut(200, function() {
                notification.remove();
            });
        }, duration);
    }
}

function showError(message, duration = 5000) {
    showNotification(message, 'error', duration);
}

function showSuccess(message, duration = 5000) {
    showNotification(message, 'success', duration);
}

function showWarning(message, duration = 5000) {
    showNotification(message, 'warning', duration);
}

function showInfo(message, duration = 5000) {
    showNotification(message, 'info', duration);
}

// ===============================
// CUSTOM CONFIRMATION DIALOG
// ===============================
let confirmationCallback = null;

function showConfirmation(message, callback) {
    confirmationCallback = callback;
    $('#confirmationMessage').text(message);
    $('#confirmationModal').fadeIn(200);
    $('.confirmation-overlay').off('click').on('click', closeConfirmation);
}

function closeConfirmation() {
    confirmationCallback = null;
    $('#confirmationModal').fadeOut(200);
}

function confirmAction() {
    if (typeof confirmationCallback === 'function') {
        const callback = confirmationCallback; // store it safely
        closeConfirmation();
        callback();
    } else {
        console.error("confirmationCallback is not a function:", confirmationCallback);
        closeConfirmation();
    }
}

// ===============================
// VALIDATION HELPERS
// ===============================
function isLettersOnly(value) {
    return /^[A-Za-z\s]+$/.test(value);
}

function isAlphanumeric(value) {
    return /^[A-Za-z0-9\s]+$/.test(value);
}

function isNumbersOnly(value) {
    return /^[0-9]+$/.test(value);
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// ===============================
// CREATE CLIENT
// ===============================
function createClient() {

    let name = $('#clientName').val().trim();

    if (!name) return showError('Client name is required');
    if (name.length < 2 || name.length > 50) return showError('Client name must be 2–50 characters');
    if (isNumbersOnly(name)) return showError('Client name cannot be numbers only');
    if (!/^[A-Za-z0-9\s()]+$/.test(name)) return showError('Client name must be alphanumeric with spaces and parentheses only');

    $.post('ajax.php', {
        type: 'client',
        action: 'create',
        name: name
    }, function (response) {

        let res = safeParse(response);

        if (res.status === "success") {
            showSuccess(res.message);
            
            // Clear form field
            $('#clientName').val('');
            
            // Refresh without page reload
            refreshClientsTable();
            refreshClientsDropdown();
        } else {
            showError(res.message);
        }

    });
}

// ===============================
// CREATE CONTACT
// ===============================
function createContact() {

    let name = $("#name").val().trim();
    let surname = $("#surname").val().trim();
    let email = $("#email").val().trim();

    if (!name || !surname || !email) return showError("All fields required");
    if (name.length < 2 || name.length > 50) return showError("Name must be 2–50 characters");
    if (surname.length < 2 || surname.length > 50) return showError("Surname must be 2–50 characters");
    if (!isLettersOnly(name)) return showError("Name letters only");
    if (!isLettersOnly(surname)) return showError("Surname letters only");
    if (!validateEmail(email)) return showError("Invalid email");

    $.post("ajax.php", {
        type: "contact",
        action: "create",
        name,
        surname,
        email
    }, function (response) {

        let res = safeParse(response);

        if (res.status === "success") {
            showSuccess(res.message);
            
            // Clear form fields
            $("#name").val('');
            $("#surname").val('');
            $("#email").val('');
            
            // Refresh without page reload
            refreshContactsTable();
            refreshContactDropdown();
        } else {
            showError(res.message);
        }

    });
}

// ===============================
// LINK CONTACT (AJAX LIVE)
// ===============================
function linkContact() {

    let client_id = $('#client_id').val();
    let contact_id = $('#contact_id').val();

    if (!client_id || !contact_id) {
        return showError("Select client and contact");
    }

    $.post('ajax.php', {
        type: 'contact',
        action: 'link',
        client_id,
        contact_id
    }, function (response) {

        let res = safeParse(response);

        if (res.status === "success") {
            showSuccess(res.message);

            refreshClientsTable();
            refreshClientsDropdown();
            refreshContactsTable();
            refreshGroupedView();
            refreshContactDropdown();

        } else {
            showError(res.message);
        }

    });
}

// ===============================
// UNLINK CONTACT (FIXED)
// ===============================
function unlink(client_id, contact_id) {

    if (!client_id || !contact_id) {
        return showError("Invalid unlink request");
    }

    showConfirmation("Are you sure you want to unlink this contact?", function() {
        $.post('ajax.php', {
            type: 'contact',
            action: 'unlink',
            client_id,
            contact_id
        }, function (response) {

            let res = safeParse(response);

            if (res.status === "success") {
                showSuccess(" Contact successfully unlinked!", 5000);

                refreshClientsTable();
                refreshClientsDropdown();
                refreshContactsTable();
                refreshGroupedView();
                refreshContactDropdown();

            } else {
                showError("✕ Failed to unlink contact: " + res.message, 5000);
            }

        });
    });
}

// ===============================
// LIVE REFRESH HELPERS
// ===============================
function refreshClientsTable() {
    $.get('ajax.php?type=refresh_clients_table', function (html) {
        $('#clientsTable').html(html);
    });
}

function refreshClientsDropdown() {
    $.get('ajax.php?type=refresh_clients', function (html) {
        $('#client_id').html(html);
    });
}

function refreshGroupedView() {
    $.get('ajax.php?type=refresh_grouped', function (html) {
        $('#groupedView').html(html);
    });
}

function refreshContactDropdown() {
    $.get('ajax.php?type=refresh_contacts', function (html) {
        $('#contact_id').html(html);
    });
}

function refreshContactsTable() {
    $.get('ajax.php?type=refresh_contacts_table', function (html) {
        $('#contactsTable').html(html);
    });
}
