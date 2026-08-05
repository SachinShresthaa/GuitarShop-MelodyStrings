<?php
// Start session and check login BEFORE header.php outputs any HTML,
// otherwise header("Location: ...") can't fire (headers already sent).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: index.php?login=required");
    exit();
}

include "header.php";

// DB connection info
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get this user's orders, joined with users for customer name/email
$sql = "SELECT o.id, o.order_token, u.name AS customer_name, u.email AS customer_email,
               o.total_price, o.status, o.created_at
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch order_items (+ product name) for these orders, grouped by order_id.
// Line items live in order_items, not on the orders row itself.
$itemsByOrder = [];
if (!empty($orders)) {
    $orderIds = array_column($orders, 'id');
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $types = str_repeat('i', count($orderIds));
    $sqlItems = "SELECT oi.order_id, oi.product_id, oi.quantity, oi.price, p.name AS product_name
                 FROM order_items oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 WHERE oi.order_id IN ($placeholders)";
    $stmtItems = $conn->prepare($sqlItems);
    $stmtItems->bind_param($types, ...$orderIds);
    $stmtItems->execute();
    $resItems = $stmtItems->get_result();
    while ($it = $resItems->fetch_assoc()) {
        $itemsByOrder[$it['order_id']][] = $it;
    }
    $stmtItems->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Orders - Melody Strings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg">
<div class="container mt-5">
  <div class="bg-white p-4 ">
    <h2 class="mb-4">My Orders</h2>

    <?php if (empty($orders)): ?>
      <div class="alert alert-info">You have no orders yet.</div>
    <?php else: ?>
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr>
            <th>Order Token</th>
            <th>Order Date</th>
            <th>Amount (Rs)</th>
            <th>Items</th>
            <th>Status</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($orders as $order): ?>
  <tr>
    <td><?= htmlspecialchars($order['order_token']) ?></td>
    <td><?= htmlspecialchars(date("Y-m-d H:i", strtotime($order['created_at']))) ?></td>
    <td><?= number_format($order['total_price'], 2) ?></td>
    <td><?= count($itemsByOrder[$order['id']] ?? []) ?></td>
    <td><?= htmlspecialchars(ucfirst($order['status'])) ?></td>
    <td class="d-flex gap-2">

      <!-- View Button -->
      <button class="btn btn-sm btn-outline-success"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#details-<?= htmlspecialchars($order['order_token']) ?>"
        aria-expanded="false">
  View
</button>


      <!-- Cancel Button -->
      <form action="cancel_order.php" method="post" onsubmit="return confirm('Are you sure you want to cancel this order?');">
        <input type="hidden" name="order_token" value="<?= htmlspecialchars($order['order_token']) ?>">
        <button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button>
      </form>

    </td>
  </tr>

  <tr class="collapse" id="details-<?= htmlspecialchars($order['order_token']) ?>">
    <td colspan="6">
      <strong>Customer Name:</strong> <?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?><br>
      <strong>Customer Email:</strong> <?= htmlspecialchars($order['customer_email'] ?? 'N/A') ?><br>
      <strong>Order Date:</strong> <?= htmlspecialchars(date("Y-m-d H:i", strtotime($order['created_at']))) ?><br>
      <strong>Cart Details:</strong>
      <ul>
        <?php
        $cart_items = $itemsByOrder[$order['id']] ?? [];
        if (!empty($cart_items)) {
          foreach ($cart_items as $item) {
            echo '<li>' . htmlspecialchars($item['product_name'] ?? 'Unknown') . ' x ' . intval($item['quantity']) . '</li>';
          }
        } else {
          echo '<li>No cart data available</li>';
        }
        ?>
      </ul>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>

      </table>
    <?php endif; ?>

    <a href="index.php" class="btn btn-outline-secondary mt-3">Back to Home</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>