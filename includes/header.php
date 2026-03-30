<?php
require_once '../includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'ReFit - Sustainable Thrift Fashion'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <meta name="description" content="Discover sustainable fashion at ReFit. Quality thrift clothing, unique finds, and eco-conscious style for everyone.">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="<?php echo isAdmin() ? '../admin/dashboard.php' : '../public/index.php'; ?>">
                        <h2>ReFit</h2>
                        <span>Thrift Store</span>
                    </a>
                </div>
                
                <div class="nav-menu">
                    <?php if (isAdmin()): ?>
                        <!-- Admin Navigation -->
                        <a href="../admin/dashboard.php">
                            <i class="fas fa-chart-line"></i>
                            Dashboard
                        </a>
                        <a href="../admin/products.php">
                            <i class="fas fa-box"></i>
                            Products
                        </a>
                        <a href="../admin/users.php">
                            <i class="fas fa-users"></i>
                            Users
                        </a>
                        <a href="../admin/orders.php">
                            <i class="fas fa-shopping-bag"></i>
                            Orders
                        </a>
                        <a href="#" onclick="showLogoutModal()" style="cursor: pointer;">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    <?php else: ?>
                        <!-- Customer Navigation -->
                        <a href="../public/index.php">
                            <i class="fas fa-home"></i>
                            Home
                        </a>
                        <a href="../public/products.php">
                            <i class="fas fa-tshirt"></i>
                            Products
                        </a>
                        <?php if (isLoggedIn()): ?>
                            <a href="../public/cart.php" id="cart-link">
                                <i class="fas fa-shopping-cart"></i>
                                Cart
                            </a>
                            <a href="../public/profile.php">
                                <i class="fas fa-user"></i>
                                Profile
                            </a>
                            <a href="#" onclick="showLogoutModal()" style="cursor: pointer;">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        <?php else: ?>
                            <a href="../public/login.php">
                                <i class="fas fa-sign-in-alt"></i>
                                Login
                            </a>
                            <a href="../public/register.php">
                                <i class="fas fa-user-plus"></i>
                                Register
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
                <div class="nav-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="logout-modal">
        <div class="logout-modal-content">
            <div class="logout-modal-header">
                <h3>Confirm Logout</h3>
            </div>
            <div class="logout-modal-body">
                <p>Are you sure you want to log out?</p>
            </div>
            <div class="logout-modal-footer">
                <button onclick="hideLogoutModal()" class="logout-btn-cancel">Cancel</button>
                <button onclick="confirmLogout()" class="logout-btn-confirm">Yes, Logout</button>
            </div>
        </div>
    </div>
    
    <main class="main-content">
