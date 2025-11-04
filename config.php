<?php
// Database connection configuration
$host = 'localhost';       // Database host (usually localhost)
$dbname = 'simple_web';   // Your database name
$username = 'amir';        // Your MySQL username
$password = 'amir';            // Your MySQL password (empty for default on local)
$charset = 'utf8mb4';

// Set up the DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // echo "Connection successful."; // Uncomment for debugging

} catch (PDOException $e) {
    // Handle connection errors
    echo "Connection failed: " . $e->getMessage();
}
?>
