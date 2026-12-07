<?php
// Update these values for your local XAMPP/MySQL setup.
$host = "localhost";
$dbname = "pixelgearx";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Log details on the server; do not expose database credentials/errors publicly.
    error_log($e->getMessage());
    http_response_code(500);
    exit("Database connection failed. Check config/db.php and ensure MySQL is running.");
}
