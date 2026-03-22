<?php

require_once '../app/models/Client.php';

class ClientController {

    public function index() {
        $client = new Client();
        return $client->all();
    }

    public function indexArray() {
        $result = $this->index();
        $data = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    // =========================
    // RENDER CLIENTS TABLE
    // =========================
    public function renderClientsTable() {

        $client = new Client();
        $result = $client->all();

        ob_start();

        if ($result && $result->num_rows > 0) {

            echo "<table class='table mt-2'>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['client_code']) . "</td>
                    <td class='text-center'>" . (int)$row['total'] . "</td>
                </tr>";
            }

            echo "</table>";

        } else {
            echo "<tr><td colspan='3'>No clients found</td></tr>";
        }

        return ob_get_clean();
    }

    // =========================
    // RENDER CLIENTS DROPDOWN
    // =========================
    public function renderClientsDropdown() {

        $client = new Client();
        $result = $client->all();

        $html = "<option value=''>Select Client</option>";

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $html .= "<option value='{$row['id']}'>
                    " . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['client_code']) . ")
                </option>";
            }
        }

        return $html;
    }

    // =========================
    // CREATE CLIENT (FIXED)
    // =========================
    public function create($post) {

        $name = trim($post['name'] ?? '');

        if ($name === '') {
            return [
                "status" => "error",
                "message" => "Client name is required"
            ];
        }

        if (strlen($name) < 2 || strlen($name) > 100) {
            return [
                "status" => "error",
                "message" => "Client name must be 2-100 characters"
            ];
        }

        // Allow alphanumeric, spaces, and parentheses
        if (!preg_match('/^[A-Za-z0-9\s()]+$/', $name)) {
            return [
                "status" => "error",
                "message" => "Client name must contain only letters, numbers, spaces, and parentheses"
            ];
        }

        $client = new Client();
        $id = $client->create($name);

        return [
            "status" => "success",
            "message" => "Client created successfully",
            "data" => [
                "id" => $id,
                "name" => $name
            ]
        ];
    }
}
