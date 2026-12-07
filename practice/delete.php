<?php
$file = 'conpig.php';

if (is_file($file)) {
    if (unlink($file)) {
        echo "Deleted: $file";
    } else {
        echo "unlink() failed for $file";
    }
} else {
    echo "File not found: $file";
}

$file = 'hello.txt';

if(is_file($file)){
    if(unlink($file)){
        echo"Delete : $file";
    }else{
        echo"unlike() Failed";
    }

}else{
    echo"File not found";
}

$conn = new mysqli("localhost","root","","file_upload");
if($conn->connect_error){
    echo"Connection faailed ".$conn->connect_error;
}else{
    echo"Connection successfully ".$conn->server_info;
}
$id = 3;

$sql = 'DELETE FROM upload WHERE id = ?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i',$id);
$stmt->execute();

echo $stmt->affected_rows . " record(s) deleted";
?>