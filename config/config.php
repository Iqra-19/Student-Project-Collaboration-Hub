<?php
/**
 * Student Project Collaboration Hub - Global Configuration
 */

// Core constants
define('BASE_URL', 'http://localhost/Student%20Project%20Collaboration%20Hub/');
define('APP_NAME', 'Student Project Collaboration Hub');

// Database Configuration (XAMPP default settings)
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_collab_hub');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session Security Configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    
    // Support secure session cookies over HTTPS if active
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    
    session_start();
}

// Global Exception/Error Handling Settings (helpful for development phase)
error_reporting(E_ALL);
ini_set('display_errors', 1);
