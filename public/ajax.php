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
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access"
    ]);
    exit;
}

// Check session timeout
if (!Auth::checkTimeout()) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "error",
        "message" => "Session expired"
    ]);
    exit;
}

header('Content-Type: application/json');

$type = $_POST['type'] ?? $_GET['type'] ?? '';
$action = $_POST['action'] ?? '';

try {

    if ($type === 'client') {

        $controller = new ClientController();

        if ($action === 'create') {
            echo json_encode($controller->create($_POST));
        }

    }

    elseif ($type === 'refresh_clients_table') {
        header('Content-Type: text/html');
        echo (new ClientController())->renderClientsTable();
        exit;
    }

    elseif ($type === 'refresh_clients') {
        header('Content-Type: text/html');
        echo (new ClientController())->renderClientsDropdown();
        exit;
    }

    elseif ($type === 'contact') {

        $controller = new ContactController();

        if ($action === 'create') {
            echo json_encode($controller->create($_POST));
        }

        if ($action === 'link') {
            echo json_encode($controller->link($_POST));
        }

        if ($action === 'unlink') {
            echo json_encode($controller->unlink($_POST));
        }
    }

    elseif ($type === 'refresh_grouped') {
        header('Content-Type: text/html');
        echo (new ContactController())->renderGroupedHTML();
        exit;
    }

    elseif ($type === 'refresh_contacts') {
        header('Content-Type: text/html');
        echo (new ContactController())->renderContactOptions();
        exit;
    }

    elseif ($type === 'refresh_contacts_table') {
        header('Content-Type: text/html');
        echo (new ContactController())->renderContactsTable();
        exit;
    }

} catch (Exception $e) {
    Logger::error("AJAX Error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
