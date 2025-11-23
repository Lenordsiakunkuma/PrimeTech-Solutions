<?php
// Database configuration
define('DB_HOST', 'localhost:3307');  // Added port 3307
define('DB_NAME', 'primetech_solutions');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_NAME', 'PrimeTech Solutions');
define('SITE_URL', 'http://localhost/primetech');

// Email configuration
define('CONTACT_EMAIL', 'contact@primetech.com');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === CREATE THE PDO CONNECTION (missing before) ===
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
