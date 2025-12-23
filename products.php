<?php
include "header.php";

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "guitar_shop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination config
$limit = 12;  // 12 products per page (4 cols * 3 rows)
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Get total products count
$totalResult = $conn->query("SELECT COUNT(*) as total FROM products");
$totalRow = $totalResult->fetch_assoc();
$totalProducts = $totalRow['total'];
$totalPages = ceil($totalProducts / $limit);

// Fetch products for current page
$stmt = $conn->prepare("SELECT * FROM products LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All Guitars - Melody Strings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fafafa;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
        Ubuntu, Cantarell, sans-serif;
      margin: 0;
      padding: 0;
    }
    
    .main-container {
      position: relative;
      max-width: 1200px;
      margin: 0 auto;
      border-radius: 12px;
    }
    
    .page-title {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 40px 0;
    }
    
    .page-title::before,
    .page-title::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #ccc;
      margin: 0 10px;
    }
    
    .page-title span {
      font-weight: 500;
      font-size: 1.35rem;
      color: #000;
    }
    
    .products-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
      margin-bottom: 40px;
    }
    
    .product-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .product-card .card-img-top {
      height: 300px;
      object-fit: contain;
      padding: 10px;
      width: 100%;
      transition: transform 0.3s ease;
    }
    
    .product-card:hover .card-img-top {
      transform: scale(1.05);
    }
    
    .product-card .card-body {
      padding: 0;
      flex-grow: 1;
    }
    
    .product-card .card-footer {
      background-color: transparent;
      border-top: none;
      padding: 15px;
      margin-top: auto;
    }
    
    .product-card .card-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
    }
    
    .product-card .price {
      font-size: 1.2rem;
      font-weight: bold;
      color: #28a745;
      margin-bottom: 12px;
    }
    
    .product-card .btn {
      border: 2px solid #6c757d;
      font-weight: bold;
      color: #6c757d;
      background-color: transparent;
      transition: all 0.3s ease;
      width: 100%;
      padding: 8px 16px;
      border-radius: 4px;
    }
    
    .product-card .btn:hover {
      background-color: #6c757d;
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    
    /* Pagination Styles */
    .pagination-container {
      margin: 40px 0;
    }
    
    .pagination {
      justify-content: center;
      margin-bottom: 20px;
    }
    
    .pagination .page-link {
      color: #6c757d;
      border: 1px solid #dee2e6;
      padding: 8px 16px;
      margin: 0 2px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }
    
    .pagination .page-link:hover {
      background-color: #6c757d;
      color: #fff;
      border-color: #6c757d;
    }
    
    .pagination .page-item.active .page-link {
      background-color: #007bff;
      border-color: #007bff;
      color: #fff;
    }
    
    .pagination .page-item.disabled .page-link {
      opacity: 0.5;
      cursor: not-allowed;
    }
    
    .next-button-container {
      text-align: center;
    }
    
    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
      padding: 10px 24px;
      font-weight: 600;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #0056b3;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }
    
    .btn-secondary {
      background-color: #6c757d;
      border-color: #6c757d;
      padding: 10px 24px;
      font-weight: 600;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    
    .btn-secondary:hover {
      background-color: #545b62;
      border-color: #545b62;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
    }
    
    .no-products {
      text-align: center;
      padding: 60px 20px;
      color: #dc3545;
      font-size: 1.2rem;
      font-weight: 600;
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
      .products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
      }
      
      .product-card .card-img-top {
        height: 250px;
      }
    }
    
    @media (max-width: 768px) {
      .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }
      
      .product-card .card-img-top {
        height: 200px;
      }
      
      .main-container {
        margin: 10px;
        padding: 15px;
      }
      
      .page-title span {
        font-size: 1.3rem;
      }
    }
    
    @media (max-width: 576px) {
      .products-grid {
        grid-template-columns: 1fr;
        gap: 15px;
      }
      
      .product-card .card-img-top {
        height: 250px;
      }
      
      .page-title span {
        font-size: 1.2rem;
      }
    }
  </style>
</head>
<body>

<div class="main-container">
  <div class="page-title">
    <span>All Products</span>
  </div>

  <?php if ($products && $products->num_rows > 0): ?>
    <div class="products-grid">
      <?php while ($p = $products->fetch_assoc()): ?>
        <div class="product-card">
          <img src="images/<?= htmlspecialchars($p['image']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($p['name']) ?>">
          
          <div class="card-body"></div>
          
          <div class="card-footer">
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="price">$<?= number_format($p['price'], 2) ?></p>
            <a href="product_detail.php?id=<?= urlencode($p['id']) ?>" 
               class="btn">View Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="no-products">
      <strong>No products available.</strong>
    </div>
  <?php endif; ?>

  <!-- Pagination -->
  <div class="pagination-container">
    <nav aria-label="Page navigation">
      <ul class="pagination">
        <!-- Previous button -->
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page - 1 ?>" tabindex="-1">Previous</a>
        </li>

        <!-- Page numbers -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>

        <!-- Next button -->
        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
        </li>
      </ul>
    </nav>

    <!-- Next button at bottom center -->
    <?php if ($page < $totalPages): ?>
      <div class="next-button-container">
        <a href="?page=<?= $page + 1 ?>" class="btn btn-primary btn-lg">Next &raquo;</a>
      </div>
    <?php endif; ?>

    <div class="text-center mt-4">
      <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include "footer.php";
?>