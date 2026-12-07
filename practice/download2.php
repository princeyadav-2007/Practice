
<?php

// 1. Database Connection
$conn = new mysqli("localhost", "root", "", "file_upload");

if ($conn->connect_error) {
    die("Database Connection Failed!");
}

// 2. Get ID From URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    exit("Invalid File ID!");
}

// 3. Fetch File Details From Database
$sql = "SELECT file_name, file_type FROM upload WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$file = $result->fetch_assoc();

$stmt->close();
$conn->close();

// 4. Check File Exists in Database
if (!$file) {
    http_response_code(404);
    exit("File not found!");
}

// 5. Get File Path
$path = __DIR__ . "/uploads/" . basename($file['file_name']);

// 6. Check File Exists in Folder
if (!is_file($path)) {
    http_response_code(410);
    exit("File missing on disk!");
}

// 7. Download File Headers
header("Content-Description: File Transfer");
header("Content-Type: " . $file['file_type']);

header(
    'Content-Disposition: attachment; filename="' .
    basename($file['file_name']) . '"'
);

header("Content-Length: " . filesize($path));
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: public");
 
// 8. Read and Download File
readfile($path);

exit;

?>
