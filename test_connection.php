<?php
/**
 * Test Database Connection
 * Run this file to verify your connection to the Debian server
 */

require_once 'config/database.php';

echo "=================================\n";
echo "  MySQL Connection Test\n";
echo "=================================\n\n";

echo "Attempting to connect to:\n";
echo "  Host: " . DB_HOST . "\n";
echo "  Database: " . DB_NAME . "\n";
echo "  User: " . DB_USER . "\n\n";

try {
    $pdo = getDBConnection();
    
    // Get server info
    $serverInfo = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
    $connectionStatus = $pdo->getAttribute(PDO::ATTR_CONNECTION_STATUS);
    
    echo "✅ Connection successful!\n\n";
    echo "Server Information:\n";
    echo "  MySQL Version: " . $serverInfo . "\n";
    echo "  Connection: " . $connectionStatus . "\n\n";
    
    // Test query
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Tables in database:\n";
    if (count($tables) > 0) {
        foreach ($tables as $table) {
            echo "  - " . $table . "\n";
        }
    } else {
        echo "  (No tables found - run setup.sql first)\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed!\n\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Troubleshooting tips:\n";
    echo "  1. Check that MySQL is running on the Debian server\n";
    echo "  2. Verify the IP address/hostname is correct\n";
    echo "  3. Ensure the username and password are correct\n";
    echo "  4. Check that the database exists\n";
    echo "  5. Verify MySQL allows remote connections:\n";
    echo "     - Edit /etc/mysql/mariadb.conf.d/50-server.cnf\n";
    echo "     - Set: bind-address = 0.0.0.0\n";
    echo "     - Restart: sudo systemctl restart mariadb\n";
    echo "  6. Check firewall allows port 3306\n";
}

echo "\n=================================\n";
?>
