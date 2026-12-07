<?php
require 'pdo_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload'])) {

    // finfo reads the file's magic bytes — never trust the client's MIME header
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($_FILES['upload']['tmp_name']);
    $size  = (int) $_FILES['upload']['size'];
    $name  = basename($_FILES['upload']['name']);
    $data  = file_get_contents($_FILES['upload']['tmp_name']);

    $stmt = $pdo->prepare(
        "INSERT INTO uploaded_files (original_name, mime_type, file_size, file_data)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$name, $mime, $size, $data]);

    echo "Stored: $name ($mime, " . number_format($size) . " bytes)";
}