<?php

require_once __DIR__ . '/../config/Database.php';

class Contact {

    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    // =========================
    // CREATE CONTACT
    // =========================
    public function create($name, $surname, $email) {

        // Validate email
        if (!EmailValidator::validate($email)) {
            Logger::warning("Invalid email attempted: {$email}");
            return false;
        }

        // Sanitize email
        $email = EmailValidator::sanitize($email);

        $stmt = $this->conn->prepare("
            INSERT INTO contacts (name, surname, email)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $name, $surname, $email);
        
        if (!$stmt->execute()) {
            Logger::error("Failed to create contact: " . $stmt->error);
            return false;
        }

        $id = $this->conn->insert_id;
        Logger::info("Contact created - ID: {$id}, Name: {$name} {$surname}, Email: {$email}");
        
        return $id;
    }

    // =========================
    // GET ALL CONTACTS
    // =========================
    public function all() {

        return $this->conn->query("
            SELECT
                ct.id,
                ct.name,
                ct.surname,
                ct.email,
                COUNT(cc.client_id) AS total_clients
            FROM contacts ct
            LEFT JOIN client_contacts cc ON ct.id = cc.contact_id
            GROUP BY ct.id
            ORDER BY ct.surname ASC, ct.name ASC
        ");
    }

    // =========================
    // GROUPED BY CLIENT
    // =========================
    public function groupedByClient() {

        return $this->conn->query("
            SELECT
                c.id AS client_id,
                c.name AS client_name,
                c.client_code,

                ct.id AS contact_id,
                ct.name AS contact_name,
                ct.surname,
                ct.email

            FROM clients c
            LEFT JOIN client_contacts cc ON cc.client_id = c.id
            LEFT JOIN contacts ct ON ct.id = cc.contact_id
            ORDER BY c.name, ct.surname
        ");
    }

    // =========================
    // LINK CONTACT
    // =========================
    public function link($client_id, $contact_id) {

        $stmt = $this->conn->prepare("
            INSERT IGNORE INTO client_contacts (client_id, contact_id)
            VALUES (?, ?)
        ");

        $stmt->bind_param("ii", $client_id, $contact_id);

        return $stmt->execute();
    }

    // =========================
    // UNLINK CONTACT (FIXED)
    // =========================
    public function unlink($client_id, $contact_id) {

        $stmt = $this->conn->prepare("
            DELETE FROM client_contacts
            WHERE client_id = ? AND contact_id = ?
        ");

        $stmt->bind_param("ii", $client_id, $contact_id);

        return $stmt->execute();
    }
}
