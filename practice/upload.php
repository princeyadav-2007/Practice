
<?php

// 1. Database Connection

$conn = new mysqli("localhost", "root", "", "file_upload");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}


// 2. Check Submit Button

if (isset($_POST['upload'])) {

    // 3. Get Form Data

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter valid name and email.");
    }


    // 4. Get File Information

    if (!isset($_FILES['myfile'])) {
        die("Please select a file.");
    }

    $filename = $_FILES['myfile']['name'];
    $file_tmp = $_FILES['myfile']['tmp_name'];
    $file_size = $_FILES['myfile']['size'];
    $file_error = $_FILES['myfile']['error'];


    // 5. Check Upload Error

    if ($file_error !== UPLOAD_ERR_OK) {
        die("File upload error! Error code: " . $file_error);
    }


    // 6. Check File Size (2 MB)

    if ($file_size > 2 * 1024 * 1024) {
        die("File size must be below 2 MB!");
    }


    // 7. Allowed File Types

    $allowed_types = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "application/pdf" => "pdf"
    ];


    // 8. Check Actual MIME Type

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file_tmp);

    if (!isset($allowed_types[$mime_type])) {
        die("Only JPG, PNG and PDF files are allowed!");
    }


    // 9. Create Upload Folder

    $folder = "uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }


    // 10. Generate Unique Filename

    $new_name = bin2hex(random_bytes(16)) . "." . $allowed_types[$mime_type];

    $destination = $folder . $new_name;


    // 11. Move File

    if (move_uploaded_file($file_tmp, $destination)) {


        // 12. Insert Data into Database

        $sql = "INSERT INTO upload
        (username, email, file_name, file_path, file_type, file_size)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            unlink($destination);
            die("SQL Error: " . $conn->error);
        }

        $stmt->bind_param(
            "sssssi",
            $username,
            $email,
            $new_name,
            $destination,
            $mime_type,
            $file_size
        );


        // 13. Execute Query

        if ($stmt->execute()) {

            echo "
            <div style='
                max-width:500px;
                margin:50px auto;
                padding:25px;
                background:#d4edda;
                color:#155724;
                border-radius:10px;
                font-family:Arial;
            '>

                <h2>File Uploaded Successfully!</h2>

                <p><b>Name:</b> " . htmlspecialchars($username) . "</p>

                <p><b>Email:</b> " . htmlspecialchars($email) . "</p>

                <p><b>File:</b> " . htmlspecialchars($new_name) . "</p>

                <p>Data Saved in Database Successfully!</p>

                <a href='upload.html'>Upload Another File</a>

            </div>";

        } else {

            echo "Database Insert Failed: " . htmlspecialchars($stmt->error);

            if (file_exists($destination)) {
                unlink($destination);
            }
        }

        $stmt->close();

    } else {

        echo "File Upload Failed!";

    }

}

$conn->close();

?>
