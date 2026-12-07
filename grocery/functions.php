
<?php

// Check whether customer or admin is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) || isset($_SESSION['admin_id']);
}

// Check admin login
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// Check customer login
function isUser() {
    return isset($_SESSION['user_id']);
}

// Safely escape HTML output
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Get total cart quantity
function cartCount() {

    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }

    $count = 0;

    foreach ($_SESSION['cart'] as $item) {
        if (is_array($item)) {
            $count += (int)($item['quantity'] ?? 0);
        } else {
            $count += (int)$item;
        }
    }

    return $count;
}

?>
