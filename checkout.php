<?php
include "header.php";




$conn = new mysqli("localhost", "root", "", "guitar_shop");

// Redirect to login if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart items from DB
$sql = "SELECT c.product_id, c.quantity, p.name, p.price, p.image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}

// Save all cart info in session
$_SESSION['cart_data'] = $cart_items;
$_SESSION['cart_total'] = $total_price;
$_SESSION['cart_item_count'] = count($cart_items);
$_SESSION['checkout_time'] = date("Y-m-d H:i:s");
$_SESSION['checkout_token'] = bin2hex(random_bytes(8)); // Optional: use to verify checkout session

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Checkout - Melody Strings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Melody Strings</a>
  </div>
</nav>

<div class="container">
  <h1 class="mb-4">Your Cart</h1>

  <?php if (count($cart_items) === 0): ?>
    <p>Your cart is empty. <a href="index.php">Go shopping</a></p>
  <?php else: ?>
    <table class="table table-bordered bg-white rounded shadow-sm">
      <thead>
        <tr>
          <th>Product</th>
          <th>Image</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart_items as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td><img src="images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 80px;"></td>
          <td>$<?= number_format($item['price'], 2) ?></td>
          <td><?= intval($item['quantity']) ?></td>
          <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="4" class="text-end fw-bold">Total:</td>
          <td class="fw-bold">$<?= number_format($total_price, 2) ?></td>
        </tr>
      </tbody>
    </table>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-outline-secondary">Continue Shopping</a>
      <form action="khalti/checkout.php" method="post">
        <button type="submit" class="btn btn-success">Proceed to Payment</button>
      </form>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
