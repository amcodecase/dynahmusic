<?php
/**
 * Database Installation Script
 * Run this script to set up the Dynah Music database
 */

require_once __DIR__ . '/../config/database.php';

function installDatabase() {
    global $pdo;
    
    try {
        echo "Starting database installation...\n";
        
        // Read the SQL file
        $sqlFile = __DIR__ . '/../database/dynahmusic_db.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception("SQL file not found: {$sqlFile}");
        }
        
        $sql = file_get_contents($sqlFile);
        if ($sql === false) {
            throw new Exception("Could not read SQL file");
        }
        
        // Split SQL into individual statements
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            function($stmt) {
                return !empty($stmt) && !preg_match('/^\s*--/', $stmt);
            }
        );
        
        echo "Executing " . count($statements) . " SQL statements...\n";
        
        // Execute each statement
        foreach ($statements as $statement) {
            if (!empty(trim($statement))) {
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    // Skip errors for statements that might already exist
                    if (strpos($e->getMessage(), 'already exists') === false && 
                        strpos($e->getMessage(), 'Duplicate entry') === false) {
                        echo "Warning: " . $e->getMessage() . "\n";
                    }
                }
            }
        }
        
        echo "Database installation completed successfully!\n";
        return true;
        
    } catch (Exception $e) {
        echo "Database installation failed: " . $e->getMessage() . "\n";
        return false;
    }
}

// Check if tables exist
function checkTablesExist() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}

// Run installation if accessed directly
if (basename($_SERVER['PHP_SELF']) === 'install.php') {
    if (php_sapi_name() === 'cli') {
        // Command line execution
        if (!checkTablesExist()) {
            installDatabase();
        } else {
            echo "Database tables already exist.\n";
        }
    } else {
        // Web browser execution
        echo "<h1>Dynah Music Database Installation</h1>";
        
        if (!checkTablesExist()) {
            echo "<p>Installing database...</p>";
            if (installDatabase()) {
                echo "<p style='color: green;'>✅ Database installed successfully!</p>";
                echo "<p><a href='../index.php'>Go to Website</a> | <a href='../admin/login.php'>Admin Login</a></p>";
            } else {
                echo "<p style='color: red;'>❌ Database installation failed!</p>";
            }
        } else {
            echo "<p style='color: blue;'>ℹ️ Database tables already exist.</p>";
            echo "<p><a href='../index.php'>Go to Website</a> | <a href='../admin/login.php'>Admin Login</a></p>";
        }
    }
}
?>
