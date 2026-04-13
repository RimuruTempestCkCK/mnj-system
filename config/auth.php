<?php
/**
 * Authentication & Session Management
 */

class Auth {
    private static $db;

    public static function init() {
        self::$db = Database::getInstance();
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Get current logged in user
     */
    public static function getUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        return $_SESSION['user'] ?? null;
    }

    /**
     * Login user
     */
    public static function login($username, $password) {
        self::$db = Database::getInstance();

        $username = self::$db->escape($username);
        $result = self::$db->query("SELECT * FROM users WHERE username = '$username'");

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'nama'     => $user['nama'],
                    'role'     => $user['role']
                ];
                return true;
            }
        }

        return false;
    }

    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
    }

    /**
     * Require login - redirect to login if not logged in
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: " . BASE_URL . "/pages/login.php");
            exit;
        }
    }

    /**
     * Require not logged in - redirect to dashboard if already logged in
     */
    public static function requireNotLogin() {
        if (self::isLoggedIn()) {
            header("Location: " . BASE_URL . "/index.php");
            exit;
        }
    }
}

// Initialize auth on every request
Auth::init();
