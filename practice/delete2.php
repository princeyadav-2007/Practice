
<?php
session_start();

$conn = new mysqli("localhost","root","","file_upload");

if($conn->connect_error){
    die("Connection failed ".$conn->connect_error);
}

$upload_dir = __DIR__.'/uploads';
$target_id = (int)($_POST['id'] ?? 0);

$select = $conn->prepare(
    "SELECT id, username, email, file_name FROM upload WHERE id=?"
);

$select->bind_param('i',$target_id);
$select->execute();

$result = $select->get_result();
$row = $result->fetch_assoc();

if(!$row){
    http_response_code(404);
    exit("No uploaded Record With targeted id $target_id");
}

// Fetch database details
$id = $row['id'];
$name = $row['username'];
$email = $row['email'];
$filename = $row['file_name'];

$filepath = $upload_dir . DIRECTORY_SEPARATOR . basename($filename);

// Delete physical file
if(is_file($filepath)){
    if(!unlink($filepath)){
        exit("File is missing or locked");
    }
}

// Delete database record
$delete = $conn->prepare("DELETE FROM upload WHERE id=?");
$delete->bind_param('i',$target_id);
$delete->execute();

if($delete->affected_rows > 0){

    $_SESSION['deleted_record'] = [
        'id' => $id,
        'name' => $name,
        'email' => $email
    ];

    header("Location: delete2.html");
    exit;

}else{
    echo "Record deletion failed";
}
?>
