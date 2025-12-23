<?php
include "header.php";
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Delete Product
if (isset($_GET['delete_product'])) {
    $id = (int) $_GET['delete_product'];
    $result = $conn->query("SELECT image FROM products WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        @unlink("../images/" . $row['image']);
    }
    $conn->query("DELETE FROM products WHERE id = $id");
    echo "<script>alert('Product deleted successfully'); window.location.href='product.php';</script>";
    exit;
}

// Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $brand_id     = (int) $_POST['brand_id'];
    $price        = (float) $_POST['price'];
    $desc         = $conn->real_escape_string($_POST['description']);

    $image_name = basename($_FILES['image']['name']);
    $image_path = "../images/" . $image_name;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
        $conn->query("INSERT INTO products (name, brand_id, price, image, description)
                     VALUES ('$product_name', $brand_id, $price, '$image_name', '$desc')");
        echo "<script>alert('Product added successfully'); window.location.href='product.php';</script>";
        exit;
    } else {
        echo "<script>alert('Failed to upload product image');</script>";
    }
}

$brands   = $conn->query("SELECT id,name FROM brands");
$products = $conn->query("SELECT products.*, brands.name AS brand_name FROM products LEFT JOIN brands ON products.brand_id = brands.id");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Products</title>
  <link rel="stylesheet" href="css/addprodct.css">
</head>
<body>

<h2>Add Product</h2>
<form method="post" enctype="multipart/form-data">
  <input type="text" name="product_name" placeholder="Product Name" required><br><br>

  <select name="brand_id" required>
    <?php while($b = $brands->fetch_assoc()): ?>
      <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
    <?php endwhile; ?>
  </select><br><br>

  <input type="number" name="price" step="0.01" placeholder="Price (Rs)" required><br><br>
  <input type="file"   name="image" accept="image/*" required><br><br>
  <textarea name="description" placeholder="Description" required></textarea><br><br>
  <button type="submit">Add Product</button>
</form>

<hr>

<h2>Products List</h2>
<table border="1" cellpadding="5">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Brand</th>
    <th>Price</th>
    <th>Image</th>
    <th>Description</th>
    <th>Action</th>
  </tr>
  <?php while($p = $products->fetch_assoc()): ?>
  <tr>
    <td><?= $p['id'] ?></td>
    <td><?= htmlspecialchars($p['name']) ?></td>
    <td><?= htmlspecialchars($p['brand_name']) ?></td>
    <td>Rs. <?= number_format($p['price'], 2) ?></td>
    <td><img src="../images/<?= htmlspecialchars($p['image']) ?>" height="50"></td>
    <td><?= htmlspecialchars($p['description']) ?></td>
    <td>
      <a href="edit_product.php?id=<?= $p['id'] ?>">Edit</a> |
      <a href="?delete_product=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
