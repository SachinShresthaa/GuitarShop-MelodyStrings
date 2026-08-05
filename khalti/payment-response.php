<?php
session_start();
include "../connection.php";

$pidx = $_GET['pidx'] ?? null;
if (!$pidx) {
    die("Error: No payment ID provided.");
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    die("Error: User not logged in.");
}

// Call Khalti API
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
    CURLOPT_HTTPHEADER => [
        'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
        'Content-Type: application/json',
    ],
]);

$response = curl_exec($curl);
curl_close($curl);

$responseArray = json_decode($response, true);
if (!$responseArray) {
    die("Invalid response from Khalti.");
}

// Extract info
$transaction_id = $responseArray['transaction_id'] ?? 'N/A';
$amount = ($responseArray['amount'] ?? 0) / 100;
$status = $responseArray['status'] ?? 'Unknown';
$method = 'Khalti';

// Save payment
$stmt = $conn->prepare("INSERT INTO payments (user_id, pidx, transaction_id, amount, status, payment_method, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param('issdss', $user_id, $pidx, $transaction_id, $amount, $status, $method);
$stmt->execute();
$stmt->close();

// Save order if successful
if ($status === 'Completed') {
    $order_token = $_SESSION['checkout_token'] ?? bin2hex(random_bytes(8));
    $cart_items = $_SESSION['cart_data'] ?? [];
    $total_price = $_SESSION['cart_total'] ?? 0;
    $order_status = 'confirmed';

    // orders table only has: user_id, order_token, total_price, status (created_at is automatic)
    $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, order_token, total_price, status) VALUES (?, ?, ?, ?)");
    $stmtOrder->bind_param("isds", $user_id, $order_token, $total_price, $order_status);
    $stmtOrder->execute();
    $order_id = $stmtOrder->insert_id;
    $stmtOrder->close();

    // Line items go in order_items, one row per cart item
    if (!empty($cart_items)) {
        $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $stmtItem->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmtItem->execute();
        }
        $stmtItem->close();
    }

    // Clear cart
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Status</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
  <?php if ($status === 'Completed'): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Payment Successful!',
        text: 'Thank you for your purchase.',
        timer: 3000,
        showConfirmButton: false
      });

      setTimeout(() => {
        window.location.href = "../index.php";
      }, 3000);
    </script>

    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
      <div class="card-body text-center">
        <h3 class="card-title text-success mb-3">🎉 Payment Successful</h3>
        <p><strong>Transaction ID:</strong> <?= htmlspecialchars($transaction_id) ?></p>
        <p><strong>Amount Paid:</strong> Rs <?= number_format($amount, 2) ?></p>
        <p><strong>Payment Method:</strong> Khalti</p>
        <p><strong>Status:</strong> <?= htmlspecialchars($status) ?></p>
        <p class="text-muted mt-4">Redirecting to homepage...</p>
      </div>
    </div>

  <?php else: ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Payment Failed or Canceled',
        text: 'Please try again.',
        timer: 3000,
        showConfirmButton: false
      });
      setTimeout(() => {
        window.location.href = "../checkout.php";
      }, 3000);
    </script>
  <?php endif; ?>
</div>

</body>
</html>