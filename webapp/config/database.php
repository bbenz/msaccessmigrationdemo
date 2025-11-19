<?php
/**
 * Database Configuration
 * Update these settings with your MySQL credentials
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'access_migration_db');  // Change this to your database name
define('DB_USER', 'root');                 // Change this to your MySQL user
define('DB_PASS', '');                     // Change this to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// Create database connection
function get_db_connection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// Test database connection
function test_db_connection() {
    try {
        $pdo = get_db_connection();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
