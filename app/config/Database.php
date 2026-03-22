<?php

    class Database {

        private static $host = "localhost";
        private static $db   = "client_system";
        private static $user = "root";
        private static $pass = "";

        public static function connect() {

            $conn = new mysqli(self::$host, self::$user, self::$pass, self::$db);

            if ($conn->connect_error) {
                die("DB Connection failed: " . $conn->connect_error);
            }

            return $conn;
        }
    }

?>