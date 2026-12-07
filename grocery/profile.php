
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database and functions
require_once 'db.php';
require_once 'functions.php';

// Customer login check
if (!isUser()) {
    header("Location: login.php");
    exit();
}

$userId = (int) $_SESSION['user_id'];

$message = '';
$error = '';


// ======================================
// UPDATE PROFILE
// ======================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_profile'])) {

    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $mobile === '') {
        $error = "Name and mobile number are required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = "Enter a valid 10-digit mobile number.";
    } else {

        // Get current profile image
        $stmt = $conn->prepare(
            "SELECT profile_image FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $oldUser = $result->fetch_assoc();

        $stmt->close();

        $profileImage = $oldUser['profile_image'] ?? '';

        // Handle profile image upload
        if (isset($_FILES['profile_image']) &&
            $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";
            } elseif ($_FILES['profile_image']['size'] > 5 * 1024 * 1024) {
                $error = "Image size must be below 5 MB.";
            } else {

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                    'image/gif'  => 'gif'
                ];

                $tmpPath = $_FILES['profile_image']['tmp_name'];

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($tmpPath);

                if (!isset($allowedTypes[$mimeType])) {
                    $error = "Only JPG, PNG, WEBP and GIF images are allowed.";
                } else {

                    $uploadDir = __DIR__ . '/uploads/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $extension = $allowedTypes[$mimeType];

                    $fileName = 'user_' . $userId . '_' .
                        bin2hex(random_bytes(8)) . '.' . $extension;

                    $destination = $uploadDir . $fileName;

                    if (move_uploaded_file($tmpPath, $destination)) {

                        $profileImage = 'uploads/' . $fileName;

                        // Delete old uploaded image
                        if (
                            !empty($oldUser['profile_image']) &&
                            strpos($oldUser['profile_image'], 'uploads/') === 0
                        ) {
                            $oldPath = __DIR__ . '/' .
                                $oldUser['profile_image'];

                            if (is_file($oldPath)) {
                                unlink($oldPath);
                            }
                        }

                    } else {
                        $error = "Unable to save uploaded image.";
                    }
                }
            }
        }

        // Update user details
        if ($error === '') {

            $stmt = $conn->prepare(
                "UPDATE users
                 SET user_name = ?, mobile_no = ?,
                     address = ?, profile_image = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "ssssi",
                $name,
                $mobile,
                $address,
                $profileImage,
                $userId
            );

            if ($stmt->execute()) {

                $_SESSION['name'] = $name;
                $_SESSION['user_name'] = $name;

                $message = "Profile updated successfully.";

            } else {
                $error = "Unable to update profile.";
            }

            $stmt->close();
        }
    }
}


// ======================================
// CHANGE PASSWORD
// ======================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['change_password'])) {

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (
        $currentPassword === '' ||
        $newPassword === '' ||
        $confirmPassword === ''
    ) {
        $error = "Please fill all password fields.";
    } elseif (strlen($newPassword) < 8) {
        $error = "New password must contain at least 8 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New password and confirm password do not match.";
    } else {

        $stmt = $conn->prepare(
            "SELECT password FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $userPassword = $result->fetch_assoc();

        $stmt->close();

        if (
            $userPassword &&
            password_verify($currentPassword, $userPassword['password'])
        ) {

            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $stmt->bind_param(
                "si",
                $hashedPassword,
                $userId
            );

            if ($stmt->execute()) {
                $message = "Password changed successfully.";
            } else {
                $error = "Unable to change password.";
            }

            $stmt->close();

        } else {
            $error = "Current password is incorrect.";
        }
    }
}


// ======================================
// GET CUSTOMER DETAILS
// ======================================

$stmt = $conn->prepare(
    "SELECT id, user_name, mobile_no, email,
            profile_image, address, created_at
     FROM users
     WHERE id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$_SESSION['name'] = $user['user_name'];
$_SESSION['user_name'] = $user['user_name'];


// ======================================
// ORDER STATISTICS
// ======================================

// Total orders
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total_orders
     FROM orders
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$totalOrders = $stmt->get_result()->fetch_assoc()['total_orders'] ?? 0;
$stmt->close();


// Delivered orders
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS delivered_orders
     FROM orders
     WHERE user_id = ? AND order_status = 'delivered'"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$deliveredOrders = $stmt->get_result()->fetch_assoc()['delivered_orders'] ?? 0;
$stmt->close();


// Total amount spent (excluding cancelled orders)
$stmt = $conn->prepare(
    "SELECT COALESCE(SUM(total_amount), 0) AS total_spent
     FROM orders
     WHERE user_id = ? AND order_status != 'cancelled'"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$totalSpent = $stmt->get_result()->fetch_assoc()['total_spent'] ?? 0;
$stmt->close();


// ======================================
// RECENT ORDERS
// ======================================

$stmt = $conn->prepare(
    "SELECT id, order_number, total_amount,
            order_status, preferred_delivery_slot, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 5"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();


// Profile image
$profileImage = !empty($user['profile_image'])
    ? $user['profile_image']
    : 'https://ui-avatars.com/api/?name=' .
        urlencode($user['user_name']) .
        '&background=dc2626&color=fff&size=150';


// Include header after PHP processing
include 'header.php';

?>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">My Profile</h2>
        <p class="text-muted">Manage your account and orders.</p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>


    <!-- PROFILE SUMMARY -->

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex align-items-center gap-3">

            <img
                src="<?= e($profileImage) ?>"
                alt="Profile"
                width="90"
                height="90"
                class="rounded-circle border"
                style="object-fit: cover;"
            >

            <div>
                <h4 class="fw-bold mb-1">
                    <?= e($user['user_name']) ?>
                </h4>

                <p class="text-muted mb-1">
                    <?= e($user['email']) ?>
                </p>

                <span class="badge bg-danger">Customer</span>
            </div>

        </div>
    </div>


    <!-- ORDER STATISTICS -->

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Orders</h6>
                    <h3 class="fw-bold">
                        <?= (int)$totalOrders ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Delivered Orders</h6>
                    <h3 class="fw-bold">
                        <?= (int)$deliveredOrders ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Spent</h6>
                    <h3 class="fw-bold">
                        ₹<?= number_format((float)$totalSpent, 2) ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>


    <div class="row g-4">

        <!-- EDIT PROFILE -->

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Personal Information</h5>
                </div>

                <div class="card-body">

                    <form
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        <input
                            type="hidden"
                            name="update_profile"
                            value="1"
                        >

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?= e($user['user_name']) ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>

                            <input
                                type="email"
                                class="form-control"
                                value="<?= e($user['email']) ?>"
                                readonly
                            >

                            <small class="text-muted">
                                Email address cannot be changed here.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>

                            <input
                                type="tel"
                                name="mobile"
                                class="form-control"
                                maxlength="10"
                                pattern="[0-9]{10}"
                                value="<?= e($user['mobile_no']) ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                            ><?= e($user['address']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Profile Image
                            </label>

                            <input
                                type="file"
                                name="profile_image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp,image/gif"
                            >

                            <small class="text-muted">
                                Maximum size: 5 MB.
                            </small>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            Update Profile
                        </button>

                    </form>

                </div>
            </div>


            <!-- CHANGE PASSWORD -->

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Change Password</h5>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <input
                            type="hidden"
                            name="change_password"
                            value="1"
                        >

                        <div class="mb-3">
                            <label class="form-label">
                                Current Password
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                New Password
                            </label>

                            <input
                                type="password"
                                name="new_password"
                                class="form-control"
                                minlength="8"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                minlength="8"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            Change Password
                        </button>

                    </form>

                </div>
            </div>

        </div>


        <!-- ACCOUNT DETAILS -->

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Account Details</h5>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Customer ID:</strong>
                        <?= (int)$user['id'] ?>
                    </p>

                    <p>
                        <strong>Account Type:</strong>
                        Customer
                    </p>

                    <p>
                        <strong>Mobile:</strong>
                        <?= e($user['mobile_no']) ?>
                    </p>

                    <p>
                        <strong>Joined:</strong>
                        <?= e($user['created_at']) ?>
                    </p>

                    <p class="mb-0">
                        <strong>Address:</strong><br>
                        <?= e($user['address']) ?>
                    </p>

                </div>
            </div>


            <!-- RECENT ORDERS -->

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                </div>

                <div class="card-body">

                    <?php if (empty($orders)): ?>

                        <p class="text-muted mb-0">
                            You have not placed any orders yet.
                        </p>

                    <?php else: ?>

                        <?php foreach ($orders as $order): ?>

                            <div class="border-bottom py-3">

                                <div class="d-flex justify-content-between">

                                    <strong>
                                        <?= e($order['order_number']) ?>
                                    </strong>

                                    <span class="badge bg-secondary">
                                        <?= e(ucfirst($order['order_status'])) ?>
                                    </span>

                                </div>

                                <p class="mb-1 mt-2">
                                    Amount:
                                    <strong>
                                        ₹<?= number_format(
                                            (float)$order['total_amount'],
                                            2
                                        ) ?>
                                    </strong>
                                </p>

                                <small class="text-muted">
                                    <?= e($order['created_at']) ?>
                                </small>

                                <?php if (!empty($order['preferred_delivery_slot'])): ?>
                                    <p class="small text-muted mb-0">
                                        Delivery:
                                        <?= e($order['preferred_delivery_slot']) ?>
                                    </p>
                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>
            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
