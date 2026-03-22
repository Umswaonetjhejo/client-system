<?php

    require_once __DIR__ . '/../config/Database.php';

    class Client {

        private $conn;

        public function __construct() {
            $this->conn = Database::connect();
        }

        public function all() {

            return $this->conn->query("
                SELECT 
                    c.*,
                    COUNT(cc.contact_id) AS total
                FROM clients c
                LEFT JOIN client_contacts cc ON c.id = cc.client_id
                GROUP BY c.id
                ORDER BY c.name ASC
            ");
        }

        public function create($name) {

            $code = $this->generateCode($name);

            $stmt = $this->conn->prepare("
                INSERT INTO clients(name, client_code)
                VALUES(?,?)
            ");

            $stmt->bind_param("ss", $name, $code);
            
            if (!$stmt->execute()) {
                Logger::error("Failed to create client: " . $stmt->error);
                return false;
            }

            $id = $this->conn->insert_id;
            Logger::info("Client created - ID: {$id}, Name: {$name}, Code: {$code}");
            
            return $id;
        }

        private function generateCode($name) {

            $letters = strtoupper(preg_replace("/[^A-Za-z]/", "", $name));
            $prefix = substr($letters, 0, 3);

            if (strlen($prefix) < 3) {
                $prefix = str_pad($prefix, 3, "A");
            }

            $i = 1;

            while (true) {

                $num = str_pad($i, 3, "0", STR_PAD_LEFT);
                $code = $prefix . $num;

                $stmt = $this->conn->prepare("
                    SELECT id FROM clients WHERE client_code = ?
                ");

                $stmt->bind_param("s", $code);
                $stmt->execute();

                if ($stmt->get_result()->num_rows === 0) {
                    return $code;
                }

                $i++;
            }
        }

        public function link($client_id, $contact_id) {

            $stmt = $this->conn->prepare("
                INSERT IGNORE INTO client_contacts(client_id, contact_id)
                VALUES(?,?)
            ");

            $stmt->bind_param("ii", $client_id, $contact_id);
            return $stmt->execute();
        }

        public function unlink($client_id, $contact_id) {

            $stmt = $this->conn->prepare("
                DELETE FROM client_contacts
                WHERE client_id = ? AND contact_id = ?
            ");

            $stmt->bind_param("ii", $client_id, $contact_id);
            return $stmt->execute();
        }
    }

?>