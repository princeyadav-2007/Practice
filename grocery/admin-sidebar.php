<?php
$adminPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Admin Sidebar -->
<div class="admin-sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-cart-shopping"></i>
        <span>FreshCart Admin</span>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header">Main</li>
        <li>
            <a href="admin.php" class="<?= $adminPage == 'admin.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="admin-products.php" class="<?= in_array($adminPage, ['admin-products.php','admin-add-product.php','admin-edit-product.php']) ? 'active' : '' ?>">
                <i class="fa-solid fa-box"></i> Products
            </a>
        </li>
        <li>
            <a href="admin.php#orders" class="">
                <i class="fa-solid fa-receipt"></i> Orders
            </a>
        </li>
        <li class="menu-header">Manage</li>
        <li>
            <a href="#">
                <i class="fa-solid fa-users"></i> Customers
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fa-solid fa-chart-line"></i> Reports
            </a>
        </li>
        <li class="menu-header">Account</li>
        <li>
            <a href="#">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </li>
        <li>
            <a href="admin-login.php" class="text-danger">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </li>
    </ul>
</div>