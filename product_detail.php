<?php

include "header.php";  // If header.php outputs anything before session_start(), move session_start() there

$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_id = $_GET['id'] ?? 0;
$product_id = intval($product_id);  // sanitize

$product = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();

if (!$product) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Product not found.</div></div>";
    include "footer.php";
    exit();
}

// Calculate total quantity in cart
$cart = $_SESSION['cart'] ?? [];
$totalCartQty = 0;
foreach ($cart as $qty) {
    $totalCartQty += $qty;
}

// Handle POST add to cart (if this page processes it)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = intval($_POST['quantity'] ?? 1);
    if ($qty < 1) $qty = 1;

    $cart[$product_id] = ($cart[$product_id] ?? 0) + $qty;
    $_SESSION['cart'] = $cart;

    // Update total qty for badge after adding
    $totalCartQty = 0;
    foreach ($cart as $qty) {
        $totalCartQty += $qty;
    }

    // Optionally redirect to cart or same page to avoid resubmission
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($product['name']) ?> - Details</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">


<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8 bg-white p-4 rounded shadow-sm">
      <h1 class="mb-4"><?= htmlspecialchars($product['name']) ?></h1>

      <div class="row">
        <div class="col-md-5">
          <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded">
        </div>
        <div class="col-md-7">
          <h3 class="text-success mb-1">NPR <?= number_format($product['price'], 2) ?></h3>

          <div id="subtotal" class="mb-3 text-success fw-bold"></div>
          <p class="mb-4"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

          <form method="post" action="add-to-cart.php" class="d-flex flex-column gap-3" style="max-width: 200px;">
            <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>" />
            <label for="quantity" class="form-label">Quantity:</label>
            <div class="input-group">
              <button type="button" class="btn btn-outline-secondary" id="btn-decrement">-</button>
              <input type="number" id="quantity" name="quantity" class="form-control text-center" value="1" min="1" />
              <button type="button" class="btn btn-outline-secondary" id="btn-increment">+</button>
            </div>

            <button type="submit" class="btn btn-success btn-lg mt-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M0 1a1 1 0 0 1 1-1h1.11a1 1 0 0 1 .988.836L3.89 4H14a1 1 0 0 1 .96 1.272l-2.5 7A1 1 0 0 1 11.5 12H4a1 1 0 0 1-.988-1.164L4.89 4H2.5a1 1 0 0 1-1-1V1z"/>
              </svg>
              Add to Cart & Checkout
            </button>
          </form>

          <div class="mt-4 d-flex justify-content-between">
            <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
            <a href="cart.php" class="btn btn-outline-secondary">View Cart</a>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const btnDecrement = document.getElementById('btn-decrement');
  const btnIncrement = document.getElementById('btn-increment');
  const quantityInput = document.getElementById('quantity');
  const price = <?= json_encode($product['price']) ?>;
  const subtotalEl = document.getElementById('subtotal');

  function updateSubtotal() {
    let qty = parseInt(quantityInput.value);
    if (isNaN(qty) || qty < 1) qty = 1;
    const subtotal = qty * price;
    subtotalEl.textContent = `Subtotal: $${subtotal.toFixed(2)}`;
  }

  btnDecrement.addEventListener('click', () => {
    let currentValue = parseInt(quantityInput.value);
    if (currentValue > 1) {
      quantityInput.value = currentValue - 1;
      updateSubtotal();
    }
  });

  btnIncrement.addEventListener('click', () => {
    let currentValue = parseInt(quantityInput.value);
    quantityInput.value = currentValue + 1;
    updateSubtotal();
  });

  quantityInput.addEventListener('input', () => {
    if (quantityInput.value === '' || quantityInput.value < 1) {
      quantityInput.value = 1;
    }
    updateSubtotal();
  });

  // Initial subtotal display
  updateSubtotal();
</script>

</body>
</html>
