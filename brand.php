<?php
include "header.php";

// Connect to the database
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get brand ID from URL or default to first brand
$brand_id = $_GET['brand'] ?? 0;

// If no brand specified, get the first brand
if ($brand_id == 0) {
    $firstBrandResult = $conn->query("SELECT id FROM brands ORDER BY id ASC LIMIT 1");
    if ($firstBrandResult && $firstBrandResult->num_rows > 0) {
        $firstBrand = $firstBrandResult->fetch_assoc();
        $brand_id = $firstBrand['id'];
    }
}

// Fetch single brand info using prepared statement
$stmt = $conn->prepare("SELECT name, image FROM brands WHERE id = ?");
$stmt->bind_param("i", $brand_id);
$stmt->execute();
$brandResult = $stmt->get_result();
$brand = $brandResult->fetch_assoc();

// Fetch all brands with logo for sidebar
$brands = $conn->query("SELECT id, name, logo FROM brands ORDER BY name ASC");

// Fetch products for this brand using prepared statement
$stmt2 = $conn->prepare("SELECT * FROM products WHERE brand_id = ?");
$stmt2->bind_param("i", $brand_id);
$stmt2->execute();
$products = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($brand['name'] ?? 'Brand') ?> Guitars - Melody Strings</title>
 <link rel="stylesheet" href="css/brand.css">
  <style>
    /* (Your existing CSS remains unchanged, omitted here for brevity) */
    /* ... */
    body {
      background-color: #fafafa;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
        Ubuntu, Cantarell, sans-serif;
      margin: 0;
      padding: 0;
    }
    
    .main-container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .page-title {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 30px 0;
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
      font-size: 1.5rem;
      color: #000;
    }
    
    .content-wrapper {
      border-radius: 12px;
      overflow: hidden;
    }
    
    .sidebar {
      border-right: 2px solid #dee2e6;
      padding: 20px;
      min-height: 550px;
    }
    
    .sidebar h5 {
      color: #333;
      font-size:20px;
      font-weight: 600;
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 2px solid rgb(205, 206, 206);
    }
    
    .brand-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .brand-item {
      margin-bottom: 8px;
    }
    
    .brand-link {
      display: flex;
      align-items: center;
      padding: 12px 15px;
      text-decoration: none;
      color: #333;
      border-radius: 8px;
      transition: all 0.3s ease;
      background-color: transparent;
      border: 1px solid transparent;
    }
    
    .brand-link:hover {
      background-color: #e9ecef;
      color:rgb(126, 127, 128);
      transform: translateX(5px);
    }
    
    .brand-link.active {
      background-color:rgb(155, 156, 156);
      color: #fff;
    }
    
    .brand-link img {
      width: 35px;
      height: 35px;
      object-fit: cover;
      margin-right: 12px;
      border-radius: 50%;
      border: 2px solid #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .brand-link.active img {
      border-color: #fff;
    }
    
    .brand-link span {
      font-weight: 500;
      font-size: 0.95rem;
    }
    
    .main-content {
      padding: 30px;
    }
    
    .brand-header {
      margin-bottom: 30px;
      text-align: center;
    }
    
    .brand-header h3 {
      color: #333;
      font-weight: 600;
      margin-bottom: 20px;
    }
    
    .brand-image {
      max-height: 150px;
      max-width: 300px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .products-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-bottom: 30px;
    }
    .product-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  text-align: center;
  padding: 16px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.product-card .card-img-top {
  max-height: 300px;
  object-fit: contain;
  margin-bottom: 12px;
}

.product-card .card-title {
  font-size: 1.1rem;
  font-weight: 600;
  margin-bottom: 8px;
  color: #222;
}

.price {
  font-size: 1.2rem;
  font-weight: bold;
  color: #28a745; /* Green */
  margin-bottom: 20px;
  margin-top: 20px;
}

.product-card .btn {
border: 2px solid #6c757d;
    font-weight: bold;
    color: #6c757d;
    background-color: transparent;
    transition: all 0.3s ease;
    width: 100%;
    padding: 8px 80px;
    border-radius: 4px;
}

.product-card .btn:hover {
  background-color: #6c757d;
  color: #fff;
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

    .no-products {
      text-align: center;
      padding: 60px 20px;
      color: #dc3545;
      font-size: 1.2rem;
      font-weight: 600;
    }
    
    .back-button {
      background-color: #6c757d;
      border-color: #6c757d;
      padding: 10px 24px;
      font-weight: 600;
      border-radius: 6px;
      transition: all 0.3s ease;
      text-decoration: none;
      color: #fff;
      display: inline-block;
    }
    
    .back-button:hover {
      background-color: #545b62;
      border-color: #545b62;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
      color: #fff;
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
      .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
      }
      
      .product-card .card-img-top {
        height: 200px;
      }
      
      .main-container {
        padding: 15px;
      }
    }
    
    @media (max-width: 768px) {
      .content-wrapper {
        display: block;
      }
      
      .sidebar {
        border-right: none;
        border-bottom: 1px solid #dee2e6;
        min-height: auto;
      }
      
      .products-grid {
        grid-template-columns: 1fr;
        gap: 15px;
      }
      
      .product-card .card-img-top {
        height: 250px;
      }
      
      .main-content {
        padding: 20px;
      }
      
      .page-title span {
        font-size: 1.3rem;
      }
    }
    
    @media (max-width: 576px) {
      .main-container {
        padding: 10px;
      }
      
      .main-content {
        padding: 15px;
      }
      
      .page-title span {
        font-size: 1.2rem;
      }
    }
    .row{
      display:flex;
    }
  </style>
</head>
<body>

<div class="main-container">
  <div class="page-title">
    <span>Browse by Brand</span>
  </div>

  <div class="content-wrapper">
    <div class="row">
      <!-- Sidebar -->
      <div class="col">
        <aside class="sidebar">
          <h5>Brands</h5>
          <ul class="brand-list">
            <?php if ($brands && $brands->num_rows > 0): ?>
              <?php while ($b = $brands->fetch_assoc()): ?>
                <li class="brand-item">
                  <a
                    class="brand-link <?= ($b['id'] == $brand_id) ? 'active' : '' ?>"
                    href="brand.php?brand=<?= $b['id'] ?>"
                  >
                    <?php if (!empty($b['logo'])): ?>
                      <img
                        src="images/<?= htmlspecialchars($b['logo']) ?>"
                        alt="<?= htmlspecialchars($b['name']) ?>"
                      />
                    <?php else: ?>
                      <div
                        style="
                          width: 35px;
                          height: 35px;
                          background: #ddd;
                          border-radius: 50%;
                          margin-right: 12px;
                        "
                      ></div>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($b['name']) ?></span>
                  </a>
                </li>
              <?php endwhile; ?>
            <?php endif; ?>
          </ul>
        </aside>
      </div>

      <!-- Main Content -->
      <div class="col">
        <main class="main-content">
          <div class="brand-header">
            <!--<h3><?= htmlspecialchars($brand['name'] ?? 'Unknown Brand') ?> Guitars</h3>-->
            <?php if (!empty($brand['image'])): ?>
              <img
                src="images/<?= htmlspecialchars($brand['image']) ?>"
                alt="<?= htmlspecialchars($brand['name']) ?>"
                class="brand-image"
              />
            <?php endif; ?>
          </div>

          <?php if ($products && $products->num_rows > 0): ?>
            <div class="products-grid">
              <?php while ($p = $products->fetch_assoc()): ?>
                <div class="product-card">
                  <img
                    src="images/<?= htmlspecialchars($p['image']) ?>"
                    class="card-img-top"
                    alt="<?= htmlspecialchars($p['name']) ?>"
                  />

                  <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                    <?php if (!empty($p['description'])): ?>
                    <?php endif; ?>
                  </div>

                  <div class="card-footer">
                    <p class="price">$<?= number_format($p['price'], 2) ?></p>
                    <a href="product_detail.php?id=<?= urlencode($p['id']) ?>" class="btn">View Details</a>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          <?php else: ?>
            <div class="no-products">
              <strong>No products found for this brand.</strong>
            </div>
          <?php endif; ?>

          <div class="text-center">
            <a href="index.php" class="back-button">Back to Home</a>
          </div>
        </main>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>