<?php

require_once '../app/models/Contact.php';

class ContactController {

    // =========================
    // CREATE CONTACT (FIXED)
    // =========================
    public function create($post) {

        $name = trim($post['name'] ?? '');
        $surname = trim($post['surname'] ?? '');
        $email = trim($post['email'] ?? '');

        // Validation
        if ($name === '' || $surname === '' || $email === '') {
            return [
                "status" => "error",
                "message" => "All fields are required"
            ];
        }

        if (strlen($name) < 2 || strlen($name) > 50) {
            return [
                "status" => "error",
                "message" => "Name must be 2-50 characters"
            ];
        }

        if (strlen($surname) < 2 || strlen($surname) > 50) {
            return [
                "status" => "error",
                "message" => "Surname must be 2-50 characters"
            ];
        }

        if (!preg_match('/^[A-Za-z\s]+$/', $name)) {
            return [
                "status" => "error",
                "message" => "Name must contain only letters"
            ];
        }

        if (!preg_match('/^[A-Za-z\s]+$/', $surname)) {
            return [
                "status" => "error",
                "message" => "Surname must contain only letters"
            ];
        }

        if (!$this->validateEmail($email)) {
            return [
                "status" => "error",
                "message" => "Invalid email format"
            ];
        }

        $contact = new Contact();
        $id = $contact->create($name, $surname, $email);

        return [
            "status" => "success",
            "message" => "Contact created successfully",
            "data" => [
                "id" => $id,
                "name" => $name,
                "surname" => $surname
            ]
        ];
    }

    // =========================
    // LINK CONTACT
    // =========================
    public function link($post) {

        $client_id = $post['client_id'] ?? null;
        $contact_id = $post['contact_id'] ?? null;

        if (!$client_id || !$contact_id) {
            return ["status"=>"error","message"=>"Missing data"];
        }

        if (!is_numeric($client_id) || !is_numeric($contact_id)) {
            return ["status"=>"error","message"=>"Invalid data format"];
        }

        $contact = new Contact();
        $ok = $contact->link($client_id, $contact_id);

        return [
            "status" => $ok ? "success" : "error",
            "message" => $ok ? "Linked successfully" : "Link failed"
        ];
    }

    // =========================
    // UNLINK CONTACT
    // =========================
    public function unlink($post) {

        $client_id = $post['client_id'] ?? null;
        $contact_id = $post['contact_id'] ?? null;

        if (!$client_id || !$contact_id) {
            return ["status"=>"error","message"=>"Missing data"];
        }

        if (!is_numeric($client_id) || !is_numeric($contact_id)) {
            return ["status"=>"error","message"=>"Invalid data format"];
        }

        $contact = new Contact();
        $ok = $contact->unlink($client_id, $contact_id);

        return [
            "status" => $ok ? "success" : "error",
            "message" => $ok ? "Unlinked successfully" : "Unlink failed"
        ];
    }

    // =========================
    // EMAIL VALIDATION
    // =========================
    private function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // =========================
    // GET ALL CONTACTS
    // =========================
    public function indexArray() {
        $result = $this->all();
        $data = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    public function all() {
        $contact = new Contact();
        return $contact->all();
    }

    // =========================
    // AJAX HTML: grouped view
    // =========================
    public function renderGroupedHTML() {

    $model = new Contact();
    $linked = $model->groupedByClient();

    $grouped = [];

    if ($linked && $linked->num_rows > 0) {
        while ($row = $linked->fetch_assoc()) {

            if (!empty($row['contact_id'])) {

                $grouped[$row['client_id']]['client_name'] = $row['client_name'];
                $grouped[$row['client_id']]['client_code'] = $row['client_code'];
                $grouped[$row['client_id']]['contacts'][] = $row;
            }
        }
    }

    ob_start();

    if (!empty($grouped)) {

        foreach ($grouped as $client) {

            echo "<h5>{$client['client_name']} ({$client['client_code']})</h5>";
            echo "<table class='table'>";

                foreach ($client['contacts'] as $c) {

                    echo "<tr>
                        <td>{$c['surname']}</td>
                        <td>{$c['contact_name']}</td>
                        <td>{$c['email']}</td>
                        <td>
                            <button class='btn btn-danger btn-sm'
                                onclick='unlink({$c['client_id']},{$c['contact_id']})'>
                                Unlink
                            </button>
                        </td>
                    </tr>";
                }

                echo "</table>";
            }

        } else {
            echo "<p>No contact(s) found</p>";
        }

        return ob_get_clean();
    }

    // =========================
    // DROPDOWN REFRESH
    // =========================
    public function renderContactOptions() {

        $model = new Contact();
        $result = $model->all();

        $html = "<option value=''>Select Contact</option>";

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $html .= "<option value='{$row['id']}'>
                    {$row['surname']} {$row['name']}
                </option>";
            }
        }

        return $html;
    }

    // =========================
    // RENDER CONTACTS TABLE
    // =========================
    public function renderContactsTable() {

        $model = new Contact();
        $result = $model->all();

        ob_start();

        if ($result && $result->num_rows > 0) {

            echo "<table class='table mt-2'>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>" . htmlspecialchars($row['surname']) . "</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                    <td class='text-center'>" . (int)$row['total_clients'] . "</td>
                </tr>";
            }

            echo "</table>";

        } else {
            echo "<p>No contact(s) found</p>";
        }

        return ob_get_clean();
    }
}

?>