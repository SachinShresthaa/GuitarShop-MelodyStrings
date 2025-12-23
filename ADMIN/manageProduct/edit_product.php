<?php
$conn = new mysqli("localhost", "root", "", "guitar_shop");

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float) $_POST['price'];
    $brand_id = (int) $_POST['brand_id'];
    $description = $conn->real_escape_string($_POST['description']);

    $conn->query("UPDATE products SET name='$name', price=$price, brand_id=$brand_id, description='$description' WHERE id=$id");

    header("Location: admin_panel.php");
    exit();
}

$brands = $conn->query("SELECT * FROM brands");
?>

<h2>Edit Product</h2>
<form method="post">
  Name: <input name="name" value="<?= $product['name'] ?>"><br>
  Price: <input name="price" value="<?= $product['price'] ?>"><br>
  Brand:
  <select name="brand_id">
    <?php while($b = $brands->fetch_assoc()): ?>
      <option value="<?= $b['id'] ?>" <?= $b['id'] == $product['brand_id'] ? 'selected' : '' ?>>
        <?= $b['name'] ?>
      </option>
    <?php endwhile; ?>
  </select><br>
  Description: <textarea name="description"><?= $product['description'] ?></textarea><br>
  <button type="submit">Update</button>
</form>
