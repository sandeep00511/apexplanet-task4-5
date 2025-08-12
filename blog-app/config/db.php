<?php
// config/db.php

// --- Database Credentials ---
$db_host = 'localhost';
$db_name = 'blog';
$db_user = 'root';
$db_pass = '';

// --- Create a PDO instance for database connection ---
try {
    // Data Source Name (DSN)
    $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

    // PDO options for a robust and secure connection
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // Create the PDO object and assign it to $conn
    $conn = new PDO($dsn, $db_user, $db_pass, $options);

} catch (PDOException $e) {
    // If connection fails, stop the script and show a clear error message.
    die("Database connection failed: " . $e->getMessage());
}
