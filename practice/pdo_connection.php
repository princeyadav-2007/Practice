<?php
// db.php — shared connection, include this in every script
$pdo = new PDO('mysql:host=localhost;dbname=contact_db', 'root', '', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// one-time setup
$pdo->exec("CREATE TABLE IF NOT EXISTS uploaded_files (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    original_name  VARCHAR(255)  NOT NULL,
    mime_type      VARCHAR(127)  NOT NULL,
    file_size      INT UNSIGNED  NOT NULL,
    file_data      MEDIUMBLOB    NOT NULL,
    uploaded_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
)");