<?php
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Fetch & delete product image
    $result = $conn->query("SELECT image FROM  brands WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        @unlink("../images/" . $row['image']);
    }

    // Delete product row
    $conn->query("DELETE FROM products WHERE id = $id");

    echo "<script>alert('Product deleted successfully'); window.location.href='index.php?products';</script>";
    exit;
} else {
    // If id not provided
    header("Location: index.php?products");
    exit;
}
?>
