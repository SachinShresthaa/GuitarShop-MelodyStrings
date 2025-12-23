<?php
session_start();

// Fetch session data
$cart_items = $_SESSION['cart_data'] ?? [];
$total_amount = $_SESSION['cart_total'] ?? 0;
$cart_item_count = $_SESSION['cart_item_count'] ?? 0;
$checkout_time = $_SESSION['checkout_time'] ?? '';
$checkout_token = $_SESSION['checkout_token'] ?? '';

// Fetch only user name and email from session
$user_name = $_SESSION['user_name'] ?? ($_SESSION['username'] ?? '');
$user_email = $_SESSION['user_email'] ?? '';
$user_phone = $_SESSION['user_phone'] ?? ''; // optional if stored

// Generate readable product list
$product_names = '';
foreach ($cart_items as $item) {
    $product_names .= $item['name'] . ' x' . $item['quantity'] . ', ';
}
$product_names = rtrim($product_names, ', ');

// Save to session if needed elsewhere
$_SESSION['product_names'] = $product_names;
$_SESSION['total_amount'] = $total_amount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Khalti Payment Integration</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="m-4">

<?php
if (isset($_SESSION['transaction_msg'])) {
    echo $_SESSION['transaction_msg'];
    unset($_SESSION['transaction_msg']);
}

if (isset($_SESSION['validate_msg'])) {
    echo $_SESSION['validate_msg'];
    unset($_SESSION['validate_msg']);
}
?>

<h1 class="text-center">Khalti Payment Integration</h1>

<div class="d-flex justify-content-center mt-3">
  <form class="row g-3 w-50 mt-4" action="payment-request.php" method="POST">
    
    <label class="fw-bold">Product Details:</label>
    <div class="col-md-6">
      <label class="form-label">Amount</label>
      <input type="text" class="form-control" name="inputAmount4" value="<?= htmlspecialchars($total_amount) ?>" readonly>
    </div>
    <div class="col-md-6">
      <label class="form-label">Purchased Order ID</label>
      <input type="text" class="form-control" id="inputPurchasedOrderId4" name="inputPurchasedOrderId4" readonly>
    </div>
    <div class="col-12">
      <label class="form-label">Purchased Order Name</label>
      <input type="text" class="form-control" name="inputPurchasedOrderName" value="<?= htmlspecialchars($product_names) ?>" >
    </div>

    <label class="fw-bold">Customer Details:</label>
    <div class="col-12">
      <label class="form-label">Name</label>
      <input type="text" class="form-control" name="inputName" value="<?= htmlspecialchars($user_name) ?>" >
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="inputEmail" value="<?= htmlspecialchars($user_email) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Phone</label>
      <input type="text" class="form-control" name="inputPhone" value="<?= htmlspecialchars($user_phone) ?>" required>
    </div>

    <!-- Hidden fields to pass full session info -->
    <input type="hidden" name="user_id" value="<?= htmlspecialchars($_SESSION['user_id'] ?? '') ?>">
    <input type="hidden" name="checkout_time" value="<?= htmlspecialchars($checkout_time) ?>">
    <input type="hidden" name="checkout_token" value="<?= htmlspecialchars($checkout_token) ?>">
    <input type="hidden" name="cart_item_count" value="<?= intval($cart_item_count) ?>">

    <div class="col-12">
      <button type="submit" name="submit" class="btn btn-success">Pay with Khalti</button>
    </div>
  </form>
</div>

<script>
  // Generate unique order ID
  function generateOrderId() {
    const timestamp = Date.now();
    const randomNum = Math.floor(Math.random() * 1000);
    return 'ORDER-' + timestamp + '-' + randomNum;
  }

  document.addEventListener('DOMContentLoaded', function () {
    const orderIdField = document.getElementById('inputPurchasedOrderId4');
    if (orderIdField) {
      orderIdField.value = generateOrderId();
    }
  });
</script>

</body>
</html>
