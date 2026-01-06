<?php

/**
 * Authentication Helper Class
 * Handles user authentication and session management
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../config/constants.php';

class Auth
{
    /**
     * Attempt to login user
     */
    public static function attempt(string $email, string $password): bool
    {
        $sql = "SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1";
        $user = Database::fetch($sql, [$email]);

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        self::login($user);
        return true;
    }

    /**
     * Login user and create session
     */
    public static function login(array $user): void
    {
        // Regenerate session ID for security
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in'] = true;
        $_SESSION['last_activity'] = time();

        // Generate CSRF token
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    /**
     * Logout current user
     */
    public static function logout(): void
    {
        // Unset all session variables
        $_SESSION = [];

        // Destroy the session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy the session
        session_destroy();
    }

    /**
     * Check if user is logged in
     */
    public static function check(): bool
    {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            return false;
        }

        // Check session timeout
        if (
            isset($_SESSION['last_activity']) &&
            (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT
        ) {
            self::logout();
            return false;
        }

        // Update last activity
        $_SESSION['last_activity'] = time();

        return true;
    }

    /**
     * Check if user is guest (not logged in)
     */
    public static function guest(): bool
    {
        return !self::check();
    }

    /**
     * Get current user ID
     */
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get current user role
     */
    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    /**
     * Get current user name
     */
    public static function name(): ?string
    {
        return $_SESSION['user_name'] ?? null;
    }

    /**
     * Get current user email
     */
    public static function email(): ?string
    {
        return $_SESSION['user_email'] ?? null;
    }

    /**
     * Get full user data from database
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        $sql = "SELECT id, role, name, email, phone, address, status, created_at 
                FROM users WHERE id = ?";
        return Database::fetch($sql, [self::id()]);
    }

    /**
     * Check if current user has specific role
     */
    public static function hasRole(string $role): bool
    {
        return self::role() === $role;
    }

    /**
     * Check if current user has any of the specified roles
     */
    public static function hasAnyRole(array $roles): bool
    {
        return in_array(self::role(), $roles);
    }

    /**
     * Check if current user is admin
     */
    public static function isAdmin(): bool
    {
        return self::hasRole(ROLE_ADMIN);
    }

    /**
     * Check if current user is tutor
     */
    public static function isTutor(): bool
    {
        return self::hasRole(ROLE_TUTOR);
    }

    /**
     * Check if current user is student
     */
    public static function isStudent(): bool
    {
        return self::hasRole(ROLE_STUDENT);
    }

    /**
     * Get CSRF token
     */
    public static function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCsrf(string $token): bool
    {
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /**
     * Generate CSRF hidden input field
     */
    public static function csrfField(): string
    {
        return '<input type="hidden" name="_token" value="' . self::csrfToken() . '">';
    }

    /**
     * Require authentication - redirect to login if not authenticated
     */
    public static function requireAuth(): void
    {
        if (self::guest()) {
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            header('Location: ' . APP_URL . '/index.php?page=login');
            exit;
        }
    }

    /**
     * Require specific role
     */
    public static function requireRole(string $role): void
    {
        self::requireAuth();

        if (!self::hasRole($role)) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    /**
     * Require any of the specified roles
     */
    public static function requireAnyRole(array $roles): void
    {
        self::requireAuth();

        if (!self::hasAnyRole($roles)) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    /**
     * Hash password
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Verify password
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Get redirect URL based on user role
     */
    public static function dashboardUrl(): string
    {
        switch (self::role()) {
            case ROLE_ADMIN:
                return APP_URL . '/index.php?page=admin';
            case ROLE_TUTOR:
                return APP_URL . '/index.php?page=tutor';
            case ROLE_STUDENT:
                return APP_URL . '/index.php?page=student';
            default:
                return APP_URL . '/index.php?page=login';
        }
    }
}
