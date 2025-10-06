<?php
/**
 * Database Status Check
 * Check if database connection and tables are working properly
 */

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Status Check - Dynah Music</title>
    <link rel="stylesheet" href="../assets/css/index.css">
</head>
<body>
    <h1>🎵 Dynah Music - Database Status Check</h1>
    
    <?php
    // Test database connection
    try {
        require_once __DIR__ . '/../config/database.php';
        
        if ($pdo) {
            echo '<div class="status-card success">';
            echo '<h2>✅ Database Connection</h2>';
            echo '<p>Successfully connected to MySQL database.</p>';
            echo '</div>';
            
            // Check if tables exist
            $tables = ['users', 'artists', 'songs', 'categories', 'news', 'interviews'];
            $existing_tables = [];
            $missing_tables = [];
            
            foreach ($tables as $table) {
                try {
                    $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
                    if ($stmt->rowCount() > 0) {
                        $existing_tables[] = $table;
                    } else {
                        $missing_tables[] = $table;
                    }
                } catch (PDOException $e) {
                    $missing_tables[] = $table;
                }
            }
            
            if (empty($missing_tables)) {
                echo '<div class="status-card success">';
                echo '<h2>✅ Database Tables</h2>';
                echo '<p>All required tables exist:</p>';
                echo '<ul>';
                foreach ($existing_tables as $table) {
                    echo "<li>{$table}</li>";
                }
                echo '</ul>';
                echo '</div>';
                
                // Test data retrieval
                try {
                    require_once __DIR__ . '/../includes/functions.php';
                    
                    $songs = getTrendingSongs(3);
                    $artists = getEmergingArtists(3);
                    
                    echo '<div class="status-card info">';
                    echo '<h2>📊 Sample Data</h2>';
                    echo '<p><strong>Trending Songs:</strong> ' . count($songs) . ' found</p>';
                    echo '<p><strong>Emerging Artists:</strong> ' . count($artists) . ' found</p>';
                    
                    if (empty($songs) && empty($artists)) {
                        echo '<p><em>No sample data found.</em></p>';
                        echo '<p><a href="sample_data.php" class="btn">📊 Insert Sample Data</a></p>';
                    }
                    echo '</div>';
                    
                } catch (Exception $e) {
                    echo '<div class="status-card warning">';
                    echo '<h2>⚠️ Function Test</h2>';
                    echo '<p>Database functions encountered an error:</p>';
                    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
                    echo '</div>';
                }
                
            } else {
                echo '<div class="status-card error">';
                echo '<h2>❌ Missing Tables</h2>';
                echo '<p>The following tables are missing:</p>';
                echo '<ul>';
                foreach ($missing_tables as $table) {
                    echo "<li>{$table}</li>";
                }
                echo '</ul>';
                echo '<p><a href="install.php" class="btn">Install Database Tables</a></p>';
                echo '</div>';
            }
            
        } else {
            echo '<div class="status-card error">';
            echo '<h2>❌ Database Connection Failed</h2>';
            echo '<p>Could not establish database connection.</p>';
            echo '</div>';
        }
        
    } catch (Exception $e) {
        echo '<div class="status-card error">';
        echo '<h2>❌ Connection Error</h2>';
        echo '<p>Database connection failed:</p>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '</div>';
    }
    ?>
    
    <div class="status-card info">
        <h2>🔧 Quick Actions</h2>
        <a href="install.php" class="btn">Install/Reinstall Database</a>
        <a href="sample_data.php" class="btn">Insert Sample Data</a>
        <a href="../index.php" class="btn">Go to Website</a>
        <a href="../admin/login.php" class="btn">Admin Login</a>
    </div>
    
    <div class="status-card info">
        <h2>📋 System Information</h2>
        <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
        <p><strong>PDO MySQL:</strong> <?php echo extension_loaded('pdo_mysql') ? '✅ Available' : '❌ Not Available'; ?></p>
        <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>
</body>
</html>
