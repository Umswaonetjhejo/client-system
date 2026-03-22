<?php

/**
 * Helper functions for the Client Management System
 */

// =========================
// ERROR LOGGING
// =========================
class Logger {
    
    private static $logFile = __DIR__ . '/../../logs/app.log';

    public static function log($message, $level = 'INFO') {
        
        // Ensure logs directory exists
        $logDir = dirname(self::$logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;
        
        file_put_contents(self::$logFile, $logMessage, FILE_APPEND);
    }

    public static function info($message) {
        self::log($message, 'INFO');
    }

    public static function error($message) {
        self::log($message, 'ERROR');
    }

    public static function warning($message) {
        self::log($message, 'WARNING');
    }

    public static function debug($message) {
        self::log($message, 'DEBUG');
    }
}

// =========================
// PREPARED STATEMENT WRAPPER
// =========================
class PreparedQuery {

    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    /**
     * Execute a prepared query with parameters
     * 
     * @param string $query The SQL query with placeholders (?, ?, etc.)
     * @param array $params Array of [type_string, value1, value2, ...]
     *                       Types: i=int, s=string, d=double, b=blob
     * @return mysqli_result|bool
     */
    public function execute($query, $params = []) {
        try {
            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                Logger::error("Prepare failed: " . $this->conn->error);
                return false;
            }

            // Bind parameters if provided
            if (!empty($params)) {
                // First element is the type string
                $types = $params[0];
                $values = array_slice($params, 1);

                if (count($values) > 0) {
                    $stmt->bind_param($types, ...$values);
                }
            }

            if (!$stmt->execute()) {
                Logger::error("Execute failed: " . $stmt->error);
                $stmt->close();
                return false;
            }

            return $stmt->get_result();

        } catch (Exception $e) {
            Logger::error("Query execution error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Insert data into a table
     * 
     * @param string $table Table name
     * @param array $data Associative array of column => value
     * @param array $types Type string for bind_param (e.g., "ssi")
     * @return int|bool Insert ID on success, false on failure
     */
    public function insert($table, $data, $types) {
        
        $columns = implode(',', array_keys($data));
        $placeholders = implode(',', array_fill(0, count($data), '?'));
        $query = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";

        $values = array_values($data);
        $params = array_merge([$types], $values);

        $result = $this->execute($query, $params);

        if ($result !== false) {
            return $this->conn->insert_id;
        }

        return false;
    }

    /**
     * Update data in a table
     * 
     * @param string $table Table name
     * @param array $data Associative array of column => value to update
     * @param array $where Associative array of column => value for WHERE clause
     * @param string $types Type string for bind_param (e.g., "ssii")
     * @return bool
     */
    public function update($table, $data, $where, $types) {
        
        $set = implode('=?,', array_keys($data)) . '=?';
        $whereClause = implode('=? AND ', array_keys($where)) . '=?';
        
        $query = "UPDATE {$table} SET {$set} WHERE {$whereClause}";

        $values = array_merge(array_values($data), array_values($where));
        $params = array_merge([$types], $values);

        $result = $this->execute($query, $params);
        return $result !== false;
    }

    /**
     * Delete data from a table
     * 
     * @param string $table Table name
     * @param array $where Associative array of column => value for WHERE clause
     * @param string $types Type string for bind_param (e.g., "ii")
     * @return bool
     */
    public function delete($table, $where, $types) {
        
        $whereClause = implode('=? AND ', array_keys($where)) . '=?';
        $query = "DELETE FROM {$table} WHERE {$whereClause}";

        $values = array_values($where);
        $params = array_merge([$types], $values);

        $result = $this->execute($query, $params);
        return $result !== false;
    }
}

// =========================
// EMAIL VALIDATION
// =========================
class EmailValidator {

    /**
     * Validate email address
     * 
     * @param string $email Email to validate
     * @return bool
     */
    public static function validate($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Sanitize email address
     * 
     * @param string $email Email to sanitize
     * @return string
     */
    public static function sanitize($email) {
        return filter_var($email, FILTER_SANITIZE_EMAIL);
    }
}

// =========================
// INPUT VALIDATION
// =========================
class InputValidator {

    /**
     * Validate that input contains only letters and spaces
     * 
     * @param string $input Input to validate
     * @return bool
     */
    public static function isLettersOnly($input) {
        return preg_match('/^[A-Za-z\s]+$/', $input) === 1;
    }

    /**
     * Validate that input contains only alphanumeric characters and spaces
     * 
     * @param string $input Input to validate
     * @return bool
     */
    public static function isAlphanumeric($input) {
        return preg_match('/^[A-Za-z0-9\s]+$/', $input) === 1;
    }

    /**
     * Validate that input contains only numbers
     * 
     * @param string $input Input to validate
     * @return bool
     */
    public static function isNumbersOnly($input) {
        return preg_match('/^[0-9]+$/', $input) === 1;
    }

    /**
     * Sanitize string input
     * 
     * @param string $input Input to sanitize
     * @return string
     */
    public static function sanitizeString($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

?>