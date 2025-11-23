<?php
// Test script to check basic functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>PrimeTech Solutions - System Test</h1>";

// Test 1: PHP Version
echo "<h3>1. PHP Version: " . PHP_VERSION . "</h3>";

// Test 2: Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    echo "<p>✓ Session started successfully</p>";
} else {
    echo "<p>✓ Session already active</p>";
}

// Test 3: Database Connection
try {
    require_once 'database/connection.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✓ Database connected successfully</p>";
        
        // Test 4: Check if tables exist
        $tables = ['users', 'services', 'team_members', 'contact_messages'];
        foreach ($tables as $table) {
            $stmt = $db->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<p>✓ Table '$table' exists</p>";
            } else {
                echo "<p>✗ Table '$table' missing</p>";
            }
        }
    } else {
        echo "<p>✗ Database connection failed</p>";
    }
} catch (Exception $e) {
    echo "<p>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test 5: File Includes
$files = [
    'includes/header.php',
    'includes/footer.php', 
    'includes/navbar.php',
    'assets/css/style.css'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p>✓ File '$file' exists</p>";
    } else {
        echo "<p>✗ File '$file' missing</p>";
    }
}

echo "<hr><p><strong>If you see checkmarks for all items, your setup is working correctly!</strong></p>";
?>