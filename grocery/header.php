
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './db.php';
require_once './function.php';

$currentPage = basename($_SERVER['PHP_SELF']);

// Default Profile Image
$displayName = $_SESSION['name']
    ?? $_SESSION['admin_name']
    ?? 'Guest';

$navImg = 'https://ui-avatars.com/api/?name='
    . urlencode($displayName)
    . '&background=DC2626&color=fff&size=40';

// Fetch Customer Profile
if (isUser()) {

    $stmt = $conn->prepare(
        "SELECT profile_image, user_name
         FROM users
         WHERE id = ?"
    );

    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();

    $result = $stmt->get_result();
    $navUser = $result->fetch_assoc();

    if ($navUser) {

        $_SESSION['name'] = $navUser['user_name'];

        if (!empty($navUser['profile_image'])) {

            $imagePath = $navUser['profile_image'];

            if (file_exists($imagePath)) {
                $navImg = $imagePath;
            }
        }
    }

    $stmt->close();

    $displayName = $_SESSION['name'];
}

// Admin Name
if (isAdmin()) {
    $displayName = $_SESSION['admin_name'] ?? 'Admin';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshCart Grocery - Premium Online Grocery Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Sticky Navbar -->
<nav class="navbar navbar-expand-lg sticky-top navbar-custom shadow-sm">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <i class="fa-solid fa-cart-shopping text-white fs-3"></i>
            <span class="fw-bold text-white fs-4">FreshCart
                <span class="fw-light fs-6 opacity-75">Grocery</span>
            </span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fa-solid fa-bars text-white fs-3"></i>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-1">

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='index.php'?'active':'' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='shop.php'?'active':'' ?>" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='order.php'?'active':'' ?>" href="order.php">My Orders</a>
                </li>

                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link position-relative cart-link <?= $currentPage=='cart.php'?'active':'' ?>" href="cart.php">
                        <i class="fa-solid fa-cart-shopping fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-white text-danger shadow-sm"
                              style="font-size:0.7rem;"><?= cartCount() ?></span>
                    </a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <!-- Logged-in User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                           href="#" data-bs-toggle="dropdown">
                            <img src="<?= e($navImg) ?>" alt="Profile"
                                 class="nav-avatar">
                            <span class="d-none d-lg-inline"><?php= e($displayName) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="min-width:220px;">
                            <!-- Header with avatar -->
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= e($navImg) ?>" class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                                    <div>
                                        <div class="fw-bold small"><?= e($displayName) ?></div>
                                        <small class="text-muted" style="font-size:0.75rem;">
                                            <?= isAdmin() ? 'Administrator' : 'Customer' ?>
                                        </small>
                                    </div>
                                </div>
                            </li>
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="fa-solid fa-user me-2 text-danger"></i>My Profile
                            </a></li>
                            <li><a class="dropdown-item" href="order.php">
                                <i class="fa-solid fa-receipt me-2 text-danger"></i>My Orders
                            </a></li>
                            <li><a class="dropdown-item" href="cart.php">
                                <i class="fa-solid fa-cart-shopping me-2 text-danger"></i>My Cart
                            </a></li>
                            <?php if (isAdmin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="admin.php">
                                    <i class="fa-solid fa-gauge-high me-2 text-danger"></i>Admin Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="admin-products.php">
                                    <i class="fa-solid fa-box me-2 text-danger"></i>Manage Products
                                </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Guest Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user me-1"></i>Account
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li><a class="dropdown-item" href="login.php">
                                <i class="fa-solid fa-right-to-bracket me-2 text-danger"></i>User Login
                            </a></li>
                            <li><a class="dropdown-item" href="register.php">
                                <i class="fa-solid fa-user-plus me-2 text-danger"></i>User Register
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="admin-login.php">
                                <i class="fa-solid fa-shield-halved me-2 text-danger"></i>Admin Login
                            </a></li>
                        </ul>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>