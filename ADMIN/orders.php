<?php
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all orders, joined with users for customer name/email
$result = $conn->query("
    SELECT o.id, o.user_id, o.order_token, o.total_price, o.status, o.created_at,
           u.name AS customer_name, u.email AS customer_email
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");

// Fetch all order_items (with product name) and group them by order_id
$itemsByOrder = [];
$resItems = $conn->query("
    SELECT oi.order_id, oi.product_id, oi.quantity, oi.price, p.name AS product_name
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
");
if ($resItems && $resItems->num_rows > 0) {
    while ($it = $resItems->fetch_assoc()) {
        $itemsByOrder[$it['order_id']][] = $it;
    }
}

// Attach item_count / cart_data / checkout_time to each order, and total up products ordered
$totalProducts = 0;
$orders = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $items = $itemsByOrder[$row['id']] ?? [];
        $qtySum = 0;
        foreach ($items as $it) {
            $qtySum += (int)$it['quantity'];
        }
        $row['item_count'] = $qtySum;
        $row['cart_data'] = json_encode($items);
        $row['checkout_time'] = $row['created_at'];

        $orders[] = $row;
        $totalProducts += $qtySum;
    }
}

// Fetch all products to map id => name
$productMap = [];
$resProd = $conn->query("SELECT id, name FROM products");
if ($resProd && $resProd->num_rows > 0) {
    while ($p = $resProd->fetch_assoc()) {
        $productMap[$p['id']] = $p['name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Orders & Details</title>
<style>
  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
        Ubuntu, Cantarell, sans-serif;;
    background: #f5f5f5;
}

/* Heading and Summary */
h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #0c0c0c;
}

.total-products {
    font-weight: bold;
    font-size: 22px;
    margin: 10px 0 20px 100px;
    color: #000;
}

/* Table styling matching users.css */
table {
    width: 90%;
    border-collapse: collapse;
    margin: 20px 100px;
    background: #d4d2d2;
}

th, td {
    padding: 15px;
    color: black;
    font-size: 18px;
    border: 2px solid white;
}

th {
    background-color: #2E2E2E;
    color: white;
    text-transform: uppercase;
    font-weight: bold;
}

tr:hover {
    background-color: #a8a3a3ff;
}

a.details-link {
    color: #f44336;
    text-decoration: none;
}
a.details-link:hover {
    color: #ff0000;
}

/* Modal (popup) */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.4);
}

.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
    max-width: 600px;
    position: relative;
}

.close-btn {
    position: absolute;
    right: 10px; top: 5px;
    font-size: 28px;
    font-weight: bold;
    color: #aaa;
}


/* Cart (inner table) */
.cart-table {
    width: 80%;
    border-collapse: collapse;
}

.cart-table th, .cart-table td {
    border: 1px solid white;
    padding: 10px;
    font-size: 16px;
}

.cart-table th {
    background-color: #2E2E2E;
    color: white;
    text-transform: uppercase;
    font-weight: bold;
}

</style>
</head>
<body>

<h1>All Orders</h1>
<div class="total-products">Total Products Ordered: <?= $totalProducts ?></div>

<table aria-label="Orders Table">
  <thead>
    <tr>
      <th>Order ID</th>
      <th>User ID</th>
      <th>Order Token</th>
      <th>Customer Name</th>
      <th>Customer Email</th>
      <th>Total Price (Rs)</th>
      <th>Item Count</th>
      <th>Checkout Time</th>
      <th>Status</th>
      <th>Details</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($orders)): ?>
      <tr><td colspan="10">No orders found.</td></tr>
    <?php else: ?>
      <?php foreach ($orders as $order): ?>
        <tr>
          <td><?= htmlspecialchars($order['id']) ?></td>
          <td><?= htmlspecialchars($order['user_id']) ?></td>
          <td><?= htmlspecialchars($order['order_token']) ?></td>
          <td><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($order['customer_email'] ?? 'N/A') ?></td>
          <td><?= number_format($order['total_price'], 2) ?></td>
          <td><?= htmlspecialchars($order['item_count']) ?></td>
          <td><?= htmlspecialchars($order['checkout_time']) ?></td>
          <td><?= htmlspecialchars($order['status']) ?></td>
          <td>
            <a href="javascript:void(0);" 
               class="details-link" 
               data-cart='<?= htmlspecialchars($order['cart_data'], ENT_QUOTES) ?>'
               onclick="showCartDetails(this)">View Details</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<!-- Modal -->
<div id="cartModal" class="modal" aria-hidden="true" role="dialog" aria-labelledby="modalTitle" aria-modal="true">
  <div class="modal-content">
    <span class="close-btn" onclick="closeModal()" aria-label="Close">&times;</span>
    <h2 id="modalTitle">Cart Details</h2>
    <div id="cartDetailsContent">Loading...</div>
  </div>
</div>

<script>
  const productMap = <?= json_encode($productMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

  function escapeHtml(text) {
    return text.replace(/[&<>"']/g, function(m) {
      return ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      })[m];
    });
  }

  function showCartDetails(element) {
    const cartDataStr = element.getAttribute('data-cart');
    let cartData;

    try {
      cartData = JSON.parse(cartDataStr);
    } catch (e) {
      document.getElementById('cartDetailsContent').innerHTML = '<p style="color:red;">Invalid cart data format.</p>';
      openModal();
      return;
    }

    if (!Array.isArray(cartData)) {
      document.getElementById('cartDetailsContent').innerHTML = '<p>No cart items available.</p>';
      openModal();
      return;
    }

    let html = '<table class="cart-table" aria-describedby="modalTitle"><thead><tr><th>Product Name</th><th>Quantity</th><th>Price (Rs)</th><th>Subtotal (Rs)</th></tr></thead><tbody>';
    let total = 0;

    cartData.forEach(item => {
      let name = 'N/A';
      if (item.product_id && productMap[item.product_id]) {
        name = escapeHtml(productMap[item.product_id]);
      } else if(item.product_name){
        name = escapeHtml(item.product_name);
      }
      const qty = Number(item.quantity) || 0;
      const price = Number(item.price) || 0;
      const subtotal = qty * price;
      total += subtotal;

      html += `<tr>
        <td>${name}</td>
        <td>${qty}</td>
        <td>${price.toFixed(2)}</td>
        <td>${subtotal.toFixed(2)}</td>
      </tr>`;
    });

    html += `<tr>
      <td colspan="3" style="text-align:right;font-weight:bold;">Total</td>
      <td>${total.toFixed(2)}</td>
    </tr></tbody></table>`;

    document.getElementById('cartDetailsContent').innerHTML = html;
    openModal();
  }

  function openModal() {
    const modal = document.getElementById('cartModal');
    modal.style.display = 'block';
    modal.setAttribute('aria-hidden', 'false');
  }

  function closeModal() {
    const modal = document.getElementById('cartModal');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
  }

  window.onclick = function(event) {
    const modal = document.getElementById('cartModal');
    if (event.target === modal) {
      closeModal();
    }
  };

  window.addEventListener('keydown', function(event) {
    if (event.key === "Escape") {
      closeModal();
    }
  });
</script>

</body>
</html>