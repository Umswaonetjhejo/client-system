<?php  

require_once '../app/config/Database.php';
require_once '../app/models/Client.php';
require_once '../app/models/Contact.php';
require_once '../app/controllers/ClientController.php';
require_once '../app/controllers/ContactController.php';
require_once '../app/helpers/Auth.php';

// Check authentication
Auth::startSession();
if (!Auth::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Check session timeout
if (!Auth::checkTimeout()) {
    header('Location: login.php?session_expired=1');
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$clientController = new ClientController();
$contactController = new ContactController();
$contactModel = new Contact();

$clients = $clientController->indexArray();
$contacts = $contactController->indexArray();
$linked = $contactModel->groupedByClient();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/app.js"></script>
</head>

<body class="p-2 p-sm-3 p-md-4">

<!-- NOTIFICATIONS CONTAINER -->
<div id="notificationsContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 350px;"></div>

<!-- CONFIRMATION MODAL -->
<div id="confirmationModal" class="confirmation-modal" style="display: none;">
    <div class="confirmation-overlay"></div>
    <div class="confirmation-dialog">
        <div class="confirmation-header">
            <h5 class="confirmation-title">Confirm Action</h5>
        </div>
        <div class="confirmation-body">
            <p id="confirmationMessage"></p>
        </div>
        <div class="confirmation-footer">
            <button class="btn btn-secondary btn-sm" onclick="closeConfirmation()">Cancel</button>
            <button class="btn btn-danger btn-sm" onclick="confirmAction()">Confirm</button>
        </div>
    </div>
</div>

<div class="container-fluid">

<div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center mb-3 mb-md-4 gap-2">
    <h2 class="mb-0 fs-3 fs-md-2">Client Management System</h2>
    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2">
        <span class="me-0 me-sm-3 text-muted">Welcome, <strong><?= htmlspecialchars(Auth::getCurrentUser()) ?></strong></span>
        <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>
</div>

<!-- NAV TABS -->
<ul class="nav nav-tabs">

    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general">
            General
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#contacts">
            Contacts
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#linking">
            Link/Unlink Contact to Client
        </button>
    </li>

</ul>

<div class="tab-content mt-3">

<!-- ========================= -->
<!-- GENERAL TAB -->
<!-- ========================= -->
<div class="tab-pane fade show active" id="general">

<div class="card p-2 p-md-3 mb-3">

    <input id="clientName" class="form-control form-control-sm mb-2 mb-md-3"
           placeholder="Enter client name (letters & numbers, 2–50 characters)">

    <button onclick="createClient()" class="btn btn-success btn-sm">Save</button>
</div>

<div class="card p-2 p-md-3">

    <div id="clientsTable" class="table-responsive">
        <table class="table table-sm mt-2">

            <?php if(count($clients) > 0): ?>
                <?php foreach($clients as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td class="text-start"><?= htmlspecialchars($c['client_code']) ?></td>
                        <td class="text-center"><?= (int)$c['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No clients found</td></tr>
            <?php endif; ?>

        </table>
    </div>
</div>

</div>

<!-- ========================= -->
<!-- CONTACTS TAB -->
<!-- ========================= -->
<div class="tab-pane fade" id="contacts">

<div class="card p-2 p-md-3 mb-3">

    <input id="name" class="form-control form-control-sm mb-2 mb-md-3" placeholder="Enter first name">
    <input id="surname" class="form-control form-control-sm mb-2 mb-md-3" placeholder="Enter surname">
    <input id="email" class="form-control form-control-sm mb-2 mb-md-3" placeholder="Enter email">

    <button onclick="createContact()" class="btn btn-success btn-sm">Save</button>
</div>

<div class="card p-2 p-md-3">

    <div id="contactsTable" class="table-responsive">
        <?php if(count($contacts) > 0): ?>

            <table class="table table-sm mt-2">

                <?php foreach($contacts as $contact): ?>
                    <tr>
                        <td><?= htmlspecialchars($contact['surname']) ?></td>
                        <td><?= htmlspecialchars($contact['name']) ?></td>
                        <td><?= htmlspecialchars($contact['email']) ?></td>
                        <td class="text-center"><?= (int)$contact['total_clients'] ?></td>
                    </tr>
                <?php endforeach; ?>

            </table>

        <?php else: ?>
            <p>No contact(s) found</p>
        <?php endif; ?>
    </div>

</div>

</div>

<!-- ========================= -->
<!-- LINK / UNLINK TAB -->
<!-- ========================= -->
<div class="tab-pane fade" id="linking">

<div class="card p-2 p-md-3 mb-3">

    <select id="client_id" class="form-control form-control-sm mb-2 mb-md-3">
        <option value="">Select Client</option>
        <?php foreach($clients as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['name']) ?> (<?= htmlspecialchars($c['client_code']) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <select id="contact_id" class="form-control form-control-sm mb-2 mb-md-3">
        <option value="">Select Contact</option>
        <?php foreach($contacts as $contact): ?>
            <option value="<?= $contact['id'] ?>">
                <?= htmlspecialchars($contact['surname'].' '.$contact['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button onclick="linkContact()" class="btn btn-success btn-sm">Link</button>
</div>

<!-- ========================= -->
<!-- GROUPED VIEW -->
<!-- ========================= -->
<div class="card p-2 p-md-3">

<div id="groupedView" class="table-responsive">
<?php

$grouped = [];
$hasLinkedContacts = false;

if ($linked && $linked->num_rows > 0) {

    while ($row = $linked->fetch_assoc()) {

        if (!empty($row['contact_id'])) {

            $hasLinkedContacts = true;

            $clientId = $row['client_id'];

            if (!isset($grouped[$clientId])) {
                $grouped[$clientId] = [
                    'client_name' => $row['client_name'],
                    'client_code' => $row['client_code'],
                    'contacts' => []
                ];
            }

            $grouped[$clientId]['contacts'][] = [
                'surname' => $row['surname'],
                'name' => $row['contact_name'],
                'email' => $row['email'],
                'client_id' => $row['client_id'],
                'contact_id' => $row['contact_id']
            ];
        }
    }
}

if ($hasLinkedContacts) {

    foreach ($grouped as $client) {

        echo "<h5 class='mt-3'>"
            . htmlspecialchars($client['client_name'])
            . " (" . htmlspecialchars($client['client_code']) . ")</h5>";

        echo "<table class='table table-sm mt-2'>";

        foreach ($client['contacts'] as $contact) {

            echo "<tr>
                    <td>" . htmlspecialchars($contact['surname']) . "</td>
                    <td>" . htmlspecialchars($contact['name']) . "</td>
                    <td>" . htmlspecialchars($contact['email']) . "</td>
                    <td class='text-center'>
                        <button class='btn btn-danger btn-sm' style='min-height: 32px; padding: 4px 8px;'
                            onclick='unlink(" . $contact['client_id'] . "," . $contact['contact_id'] . ")'>
                            Unlink
                        </button>
                    </td>
                  </tr>";
        }

        echo "</table>";
    }

} else {
    echo "<p class='text-muted mt-3'>No contact(s) found.</p>";
}

?>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
