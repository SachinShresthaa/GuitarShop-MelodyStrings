<?php
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // delete logo file
    $result = $conn->query("SELECT logo FROM brands WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        @unlink("../images/" . $row['logo']);
    }

    // delete from table
    $conn->query("DELETE FROM brands WHERE id = $id");
    echo "<script>alert('Brand deleted successfully'); window.location.href='index.php?products';</script>";
    exit;
} else {
    header("Location: index.php?products");
    exit;
}
