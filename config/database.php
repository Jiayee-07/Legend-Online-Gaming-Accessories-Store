<?php

// =====================================================
// LEGEND GAMING
// Database Connection Configuration
// =====================================================

$host = "localhost";
$port = "3306";
$dbname = "legend_gaming";
$username = "root";
$password = "";
$charset = "utf8mb4";

// Database connection string
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

// PDO configuration
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {

    // Create database connection
    $pdo = new PDO(
        $dsn,
        $username,
        $password,
        $options
    );

    // Set database session time zone
    $pdo->exec("SET time_zone = '+08:00'");

} catch (PDOException $e) {

    // Record detailed error in server log
    error_log("Database connection failed: " . $e->getMessage());

    // Display safe error message
    http_response_code(500);
    exit("Database connection failed. Please try again later.");

}