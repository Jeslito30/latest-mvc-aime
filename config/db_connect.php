<?php
// Database connection settings
$servername = "localhost";
$username   = "wb_user";
$password   = "1234";
$dbname     = "Traveler_db";
$charset    = "utf8mb4";
$port       = "3306";

// PDO Data Source Name
$dsn = "mysql:host=$servername;port=$port;dbname=$dbname;charset=$charset";

// Recommended PDO options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch assoc arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // use real prepares
];

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Return clean error and stop execution
    http_response_code(500);
    echo 'Database connection failed: ' . htmlspecialchars($e->getMessage());
    exit;
}
?>