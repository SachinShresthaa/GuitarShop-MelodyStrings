<?php
session_start();
    include "header.php";
    include "../connection.php";
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="./CSS/index.css" rel="stylesheet">
</head>
<body>
<div class="main">
    <div class="nav-body">
        <nav class="nav-main">
                <div class="side-bar">
                    <a href="./index.php?dashboard">
                        <div class="nav-option">
                            <img src="./ASSETS/dashboard.png" alt="dashboard" class="option-icon">
                            <h3>Dashboard</h3>
                        </div>
                    </a>
                    <a href="./index.php?users">
                        <div class="nav-option">
                            <img src="./ASSETS/users.png" alt="users" class="option-icon">
                            <h3>Users</h3>
                        </div>
                    </a>
                    <a href="./index.php?products">
                        <div class="nav-option">
                            <img src="./ASSETS/product.png" alt="product" class="option-icon">
                            <h3>Products</h3>
                        </div>
                    </a>
                    <a href="./index.php?orders">
                        <div class="nav-option">
                            <img src="./ASSETS/order.png" alt="order" class="option-icon">
                            <h3>Orders</h3>
                        </div>
                    </a>
                    <a href="./index.php?messages">
                        <div class="nav-option">
                            <img src="./ASSETS/contact.png" alt="contact" class="option-icon">
                            <h3>Messages</h3>
                        </div>
                    </a>
                    <a href="../logout.php">
                        <div class="nav-option option6">
                            <img src="./ASSETS/logout.png" alt="Logout" class="option-icon">
                            <h3>Logout</h3>
                        </div>
                    </a>
                </div>
        </nav>
    </div>
    <div class="dashboard-main">
    <?php
        // Default load dashboard
        if (!isset($_GET['dashboard']) && !isset($_GET['users']) && !isset($_GET['products']) && !isset($_GET['orders']) && !isset($_GET['messages'])) {
            include 'dashboard.php';
        }

        if (isset($_GET['dashboard'])) {
            include 'dashboard.php';
        }

        if (isset($_GET['users'])) {
            include 'manage_users.php';
        }

        if (isset($_GET['products'])) {
            include 'manageProduct.php';
        }

        if (isset($_GET['orders'])) {
            include 'orders.php';
        }

        if (isset($_GET['messages'])) {
            include 'messages.php';
        }
    ?>
</div>

</div>
</body>
</html>

