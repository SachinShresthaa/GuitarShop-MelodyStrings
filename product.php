<?php
include "header.php ";
$conn = new mysqli("localhost", "root", "", "guitar_shop");
$brand_id = $_GET['brand'] ?? 0;
$brand = $conn->query("SELECT name, image FROM brands WHERE id=$brand_id")->fetch_assoc();
$products = $conn->query("SELECT * FROM products WHERE brand_id=$brand_id");
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= $brand['name'] ?> Guitars</title>
</head>
<body>
<h1><?= $brand['name'] ?> Guitars</h1>

<!-- Display brand image -->
<?php if (!empty($brand['image'])): ?>
  <img src="images/<?= $brand['image'] ?>" alt="<?= $brand['name'] ?>" width="300"><br>
<?php endif; ?>

<ul>
<?php while($p = $products->fetch_assoc()): ?>
  <li>
    <img src="images/<?= $p['image'] ?>" width="150"><br>
    <strong><?= $p['name'] ?></strong><br>
    $<?= $p['price'] ?><br>
    <a href="product_detail.php?id=<?= $p['id'] ?>">View</a>
  </li>
<?php endwhile; ?>
</ul>

<a href="index.php">Back to Home</a>
</body>
</html>
