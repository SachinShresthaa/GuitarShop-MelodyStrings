<?php
    include("../connection.php");

    // Total Users
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM users");
    $data = mysqli_fetch_assoc($result);
    $total_users = $data['total_users'];

    // Total Products
    $resultProducts = mysqli_query($conn, "SELECT COUNT(*) AS total_products FROM products");
    $dataProducts = mysqli_fetch_assoc($resultProducts);
    $total_products = $dataProducts['total_products'];

    // Total Orders
    $resultOrders = mysqli_query($conn, "SELECT COUNT(*) AS total_orderss FROM orderss");
    $dataOrders = mysqli_fetch_assoc($resultOrders);
    $total_orderss = $dataOrders['total_orderss'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="./CSS/dashboard.css">
</head>
<body>
<div class="container">
        <div class="head">
            <h1>DASHBOARD</h1>
        </div>
            <h2>Quick Access</h2>
            <ul>
                <li><a href="./index.php?addproduct">Add product</a></li>
                <li><a href="./index.php?room-cards">View Orders</a></li>
                <li><a href="./index.php?sharelive">Manage User</a></li>
            </ul>
        <div class="status">
            <div class="status-item">
                <h3 style="padding-bottom:25px;">Total <br>Users</h3>
                <div class="status-value">
                    <p><?php echo $total_users; ?></p>
                </div>
            </div>
            <div class="status-item">
                <h3 style="padding-bottom:10px;">Total<br>Product</h3>
                <div class="status-value">
                    <p><?php echo $total_products; ?></p>
                </div>
            </div>
            <div class="status-item">
                <h3 style="padding-bottom:10px;">Total<br>Orders</h3>
                <div class="status-value">
                    <p><?php echo $total_orderss; ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
