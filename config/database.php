<?php
/**
 * MySQL Database Connection using PDO
 */

// Database configuration
$host = 'localhost';
$port = 3306;
$database = 'dynahmusic_db';
$username = 'root';
$password = '';

// Global PDO connection variable
$pdo = null;

try {
    // First try to connect without specifying database to check if MySQL is running
    $dsn_no_db = "mysql:host={$host};port={$port};charset=utf8mb4";
    $pdo_temp = new PDO($dsn_no_db, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    // Check if database exists, create if it doesn't
    $stmt = $pdo_temp->query("SHOW DATABASES LIKE '{$database}'");
    if ($stmt->rowCount() == 0) {
        $pdo_temp->exec("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
    
    // Now connect to the specific database
    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
    // Check if tables exist, if not, auto-install
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() == 0) {
            // Tables don't exist, try to install them
            $installFile = __DIR__ . '/../setup/install.php';
            if (file_exists($installFile)) {
                include_once $installFile;
                if (function_exists('installDatabase')) {
                    installDatabase();
                }
            }
        }
    } catch (PDOException $e) {
        // Ignore errors during table check
    }
    
} catch (PDOException $e) {
    // Log the error and show a user-friendly message
    error_log("Database connection failed: " . $e->getMessage());
    
    // Show detailed error message for development
    $error_message = "Database connection failed: " . $e->getMessage();
    $error_message .= "\n\nPlease ensure:";
    $error_message .= "\n1. MySQL/MariaDB is running";
    $error_message .= "\n2. Database credentials are correct";
    $error_message .= "\n3. Database '{$database}' exists or can be created";
    
    if (php_sapi_name() === 'cli') {
        die($error_message . "\n");
    } else {
        die("<pre>" . htmlspecialchars($error_message) . "</pre>");
    }
}

/**
 * Legacy MySQLi connection function for backward compatibility
 */
function connectDB() {
    global $pdo;
    return $pdo;
}