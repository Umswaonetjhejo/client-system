<?php

/**
 * Basic Authentication System
 */

require_once __DIR__ . '/Helpers.php';

class Auth {

    // Default credentials (in production, use a database)
    private static $users = [
        'admin' => 'password123',
        'user' => 'user123'
    ];

    /**
     * Start session if not already started
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Check if user is logged in
     * 
     * @return bool
     */
    public static function isLoggedIn() {
        self::startSession();
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }

    /**
     * Login user
     * 
     * @param string $username Username
     * @param string $password Password
     * @return bool
     */
    public static function login($username, $password) {
        self::startSession();

        // Validate credentials
        if (!isset(self::$users[$username])) {
            Logger::warning("Login attempt with non-existent user: {$username}");
            return false;
        }

        if (self::$users[$username] !== $password) {
            Logger::warning("Failed login attempt for user: {$username}");
            return false;
        }

        // Create session
        $_SESSION['user_id'] = md5($username);
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();

        Logger::info("User logged in: {$username}");
        return true;
    }

    /**
     * Logout user
     * 
     * @return bool
     */
    public static function logout() {
        self::startSession();
        
        $username = $_SESSION['username'] ?? 'unknown';
        Logger::info("User logged out: {$username}");

        session_destroy();
        return true;
    }

    /**
     * Get current logged-in username
     * 
     * @return string|null
     */
    public static function getCurrentUser() {
        self::startSession();
        return $_SESSION['username'] ?? null;
    }

    /**
     * Require authentication - redirect to login if not authenticated
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            Logger::warning("Unauthorized access attempt");
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Check session timeout (30 minutes default)
     * 
     * @param int $timeout Timeout in seconds
     * @return bool
     */
    public static function checkTimeout($timeout = 1800) {
        self::startSession();

        if (!isset($_SESSION['login_time'])) {
            return false;
        }

        if (time() - $_SESSION['login_time'] > $timeout) {
            self::logout();
            return false;
        }

        // Update login time to extend session
        $_SESSION['login_time'] = time();
        return true;
    }
}

?>