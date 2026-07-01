<?php
/**
 * Student Project Collaboration Hub - Global Functions Utility
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Sanitize inputs for output in HTML to prevent XSS.
 * 
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF protection token and store in session.
 * 
 * @return string
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token from post data.
 * 
 * @param string $token
 * @return bool
 */
function validate_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

/**
 * Check if the user is authenticated.
 * 
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Restrict page access to logged in users.
 */
function require_login() {
    if (!is_logged_in()) {
        set_flash_message('danger', 'You must login to view this page.');
        header('Location: ' . BASE_URL . 'views/auth/login.php');
        exit;
    }
}

/**
 * Check user role and restrict access if mismatched.
 * 
 * @param string $required_role
 */
function require_role($required_role) {
    require_login();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $required_role) {
        set_flash_message('danger', 'Unauthorized access.');
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

/**
 * Set a session flash message.
 * 
 * @param string $type ('success', 'danger', 'info', 'warning')
 * @param string $message
 */
function set_flash_message($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Render any set session flash message.
 */
function display_flash_message() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $msg = $_SESSION['flash']['message'];
        unset($_SESSION['flash']);
        
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . sanitize($msg) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}
