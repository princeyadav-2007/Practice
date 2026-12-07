
<?php

session_start();
require_once './db.php';

$error = '';

// Check Already Logged In
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Check Form Submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Receive Form Data
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($email) || empty($password)) {

        $error = "Email and Password are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Enter a valid email address.";

    } else {

        // Fetch User From Database
        $stmt = $conn->prepare(
            "SELECT id, user_name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Verify Password
            if (password_verify($password, $user['password'])) {

                // Regenerate Session
                session_regenerate_id(true);

                // Store User Information
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['name'] = $user['user_name'];
                $_SESSION['user_email'] = $user['email'];

                $stmt->close();

                header("Location: index.php");
                exit();

            } else {

                $error = "Invalid Email or Password.";

            }

        } else {

            $error = "Invalid Email or Password.";

        }

        $stmt->close();
    }
}

include './header.php';

?>
