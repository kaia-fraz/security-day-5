<?php
/**
 * Database Configuration
 * Update these values to match your Debian server settings
 */

define('DB_HOST', '34.63.100.54');
define('DB_NAME', 'my_database');
define('DB_USER', 'app_user');
define('DB_PASS', 'DBSSSHinbrowser');  // Change this to your actual password
define('DB_CHARSET', 'utf8mb4');

/**
 * PDO Database Connection
 */
function getDBConnection() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
?>
