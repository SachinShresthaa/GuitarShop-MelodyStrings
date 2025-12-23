<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_token'])) {
    $order_token = $_POST['order_token'];

    $conn = new mysqli("localhost", "root", "", "guitar_shop");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("DELETE FROM orderss WHERE order_token = ? AND user_id = ?");
    $stmt->bind_param("si", $order_token, $user_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header("Location: orders.php");
exit();
?>
