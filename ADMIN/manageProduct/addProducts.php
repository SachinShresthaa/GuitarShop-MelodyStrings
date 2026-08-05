<?php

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

    $redirect = $_SERVER['REQUEST_URI']; // current page with querystring
    echo "<script>alert('Product deleted successfully'); window.location.href='$redirect';</script>";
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
        echo "<script>alert('Product added successfully'); window.location.href='index.php?products';</script>";
        exit;
    } else {
    }
}

$brands   = $conn->query("SELECT id,name FROM brands");
$products = $conn->query("SELECT products.*, brands.name AS brand_name FROM products LEFT JOIN brands ON products.brand_id = brands.id");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Products</title>
  <link rel="stylesheet" href="../css/addprodct.css">
</head>
<style>
.product-form {
    max-width: 650px;
    margin: 20px auto;
    padding: 30px;
    border-radius: 15px;
}

.form-group {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-size: 20px;
    margin-bottom: 8px;
}

input[type="text"],
input[type="number"],
input[type="file"],
select,
textarea {
    width: 100%;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #444;
    background-color: #d8d4d4ff;
    font-size: 16px;
}

textarea {
    min-height: 100px;
    resize: vertical;
}
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 30px;
    background: rgb(247, 75, 75);
    border-radius: 8px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    border: none;
    margin-top: 10px;
    transition: .3s;
}

.btn:hover {
    background: rgb(231, 45, 45);
}
table {
    width: 90%;
    margin-left:100px;
    border-collapse: collapse;
    margin-top: 30px;
}

table th, table td {
    padding: 12px;
    text-align: center;
    border: 2px solid #ddd;
    font-size: 16px;
}

table th {
    background-color: #2E2E2E;
    color: white;
}

table td img {
    max-width: 80px;
    border-radius: 8px;
}
.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 18px;
    margin: 2px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.3s;
    border: none;
    color: white;
}

.edit {
    background-color: #28a745; /* Green */
}

.edit:hover {
    background-color: #1e7e34;
}

.delete {
    background-color: #dc3545; /* Red */
}

.delete:hover {
    background-color: #b21f2d;
}


</style>
<body>

<form method="post" enctype="multipart/form-data" class="product-form">

  <div class="form-group">
    <label for="product_name">Product Name:</label>
    <input id="product_name" type="text" name="product_name" placeholder="Product Name" required>
  </div>

  <div class="form-group">
    <label for="brand_id">Brand:</label>
    <select id="brand_id" name="brand_id" required>
      <?php while($b = $brands->fetch_assoc()): ?>
        <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="form-group">
    <label for="price">Price (Rs):</label>
    <input id="price" type="number" name="price" step="0.01" placeholder="Price" required>
  </div>

  <div class="form-group">
    <label for="image">Product Image:</label>
    <input id="image" type="file" name="image" accept="image/*" required>
  </div>

  <div class="form-group">
    <label for="description">Description:</label>
    <textarea id="description" name="description" placeholder="Description" required></textarea>
  </div>

  <button type="submit" class="btn">Add Product</button>
</form>

<h2 style="padding-top:40px; text-align:center;">Products List</h2>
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
  <a href="edit_product.php?id=<?= $p['id'] ?>" class="action-btn edit">Edit</a>
  <a href="delete_product.php?id=<?= $p['id'] ?>" class="action-btn delete"
   onclick="return confirm('Delete this product?')">Delete</a>

</td>

  </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
