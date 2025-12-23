<?php
include "header.php";
include 'connection.php';

$brands = $conn->query("SELECT * FROM brands");

$limitNewArrivals = 12;
$stmtNew = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT ?");
$stmtNew->bind_param("i", $limitNewArrivals);
$stmtNew->execute();
$newProducts = $stmtNew->get_result();

$limit = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$totalResult = $conn->query("SELECT COUNT(*) as total FROM products");
$totalRow = $totalResult->fetch_assoc();
$totalProducts = $totalRow['total'];
$totalPages = ceil($totalProducts / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Melody Strings - Guitar Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="index.css" rel="stylesheet" />
  <style>
    .brands-slider {
      display: flex;
      overflow-x: auto;
      scroll-behavior: smooth;
      gap: 1rem;
      padding: 1rem 0;
    }
    .brand-item {
      flex: 0 0 auto;
      width: 120px;
      text-align: center;
    }
    .brand-img {
      width: 100%;
      height: auto;
      object-fit: contain;
      max-height: 80px;
    }
    .brands-slider::-webkit-scrollbar {
      display: none;
    }
    .brands-slider {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>
</head>
<body>

<div id="c">

  <!-- Top slider -->
  <div class="slider-container">
    <div class="slider-wrapper">
      <div class="slide active"><img src="ASSETS/G1.jpg" alt="Guitar 1" /></div>
      <div class="slide"><img src="ASSETS/G2.jpg" alt="Guitar 2" /></div>
      <div class="slide"><img src="ASSETS/G3.jpg" alt="Guitar 3" /></div>
      <div class="slide"><img src="ASSETS/G4.jpg" alt="Guitar 4" /></div>
      <div class="slide"><img src="ASSETS/G5.png" alt="Guitar 5" /></div>
    </div>
    <button class="nav-button prev" onclick="prevSlide()">❮</button>
    <button class="nav-button next" onclick="nextSlide()">❯</button>
    <div class="dots-container">
      <span class="dot active" onclick="currentSlide(0)"></span>
      <span class="dot" onclick="currentSlide(1)"></span>
      <span class="dot" onclick="currentSlide(2)"></span>
      <span class="dot" onclick="currentSlide(3)"></span>
      <span class="dot" onclick="currentSlide(4)"></span>
    </div>
  </div>

  <!-- New Arrivals -->
  <div class="section-title mt-5"><span>New Arrivals</span></div>
  <div class="new-arrivals-slider-container">
    <button class="nav-button prev" onclick="newArrivalsPrev()">❮</button>
    <button class="nav-button next" onclick="newArrivalsNext()">❯</button>
    <div class="new-arrivals-slider">
      <?php if ($newProducts && $newProducts->num_rows > 0): ?>
        <?php while ($p = $newProducts->fetch_assoc()): ?>
          <div class="product-card">
            <div class="card shadow-sm">
              <img src="images/<?= htmlspecialchars($p['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
              <div class="card-body p-0"></div> 
              <div class="card-footer bg-transparent border-top-0">
                <h5 class="card-title mb-1"><?= htmlspecialchars($p['name']) ?></h5>
                <p class="mb-2 fw-bold text-success">NPR. <?= number_format($p['price'], 2) ?></p>
                <a href="product_detail.php?id=<?= urlencode($p['id']) ?>" class="btn btn-outline-secondary w-100">View Details</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="text-center text-danger w-100">
          <strong>No new arrivals available.</strong>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Available Brands -->
  <div class="section-title mt-5"><span>Available Brands</span></div>
  <div class="new-arrivals-slider-container">
    <button class="nav-button prev" onclick="brandsPrev()">❮</button>
    <button class="nav-button next" onclick="brandsNext()">❯</button>
    <div class="brands-slider">
      <?php if ($brands && $brands->num_rows > 0): ?>
        <?php while($b = $brands->fetch_assoc()): ?>
          <div class="brand-item">
            <a href="brand.php?brand=<?= $b['id'] ?>" aria-label="<?= htmlspecialchars($b['name']) ?>">
              <?php if (!empty($b['logo'])): ?>
                <img src="images/<?= htmlspecialchars($b['logo']) ?>" alt="<?= htmlspecialchars($b['name']) ?>" class="brand-img" />
              <?php endif; ?>
            </a>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="text-center text-danger w-100">
          <strong>No brands available.</strong>
        </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Top image slider (unchanged)
  let currentSlideIndex = 0;
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.dot');
  const totalSlides = slides.length;

  function showSlide(n) {
    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === n);
      dots[i].classList.toggle('active', i === n);
    });
  }
  function nextSlide() {
    currentSlideIndex = (currentSlideIndex + 1) % totalSlides;
    showSlide(currentSlideIndex);
  }
  function prevSlide() {
    currentSlideIndex = (currentSlideIndex - 1 + totalSlides) % totalSlides;
    showSlide(currentSlideIndex);
  }
  function currentSlide(n) {
    currentSlideIndex = n;
    showSlide(currentSlideIndex);
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') prevSlide();
    if (e.key === 'ArrowRight') nextSlide();
  });

  let touchStartX = 0;
  document.querySelector('.slider-container').addEventListener('touchstart', e => {
    touchStartX = e.changedTouches[0].screenX;
  });
  document.querySelector('.slider-container').addEventListener('touchend', e => {
    let touchEndX = e.changedTouches[0].screenX;
    if (touchEndX - touchStartX > 50) prevSlide();
    else if (touchStartX - touchEndX > 50) nextSlide();
  });

  // ✅ 360° Infinite Scroll Setup for Sliders
  function setupInfiniteCarousel(selector) {
    const container = document.querySelector(selector);
    const items = container.children;
    const itemCount = items.length;

    if (itemCount < 2) return;

    const cloneCount = 2; // How many items to clone from both ends

    // Clone first few and append to end
    for (let i = 0; i < cloneCount; i++) {
      container.appendChild(items[i].cloneNode(true));
    }

    // Clone last few and prepend to start
    for (let i = itemCount - cloneCount - 1; i < itemCount - 1; i++) {
      container.insertBefore(items[i].cloneNode(true), container.firstChild);
    }

    const itemWidth = items[0].offsetWidth + 16; // includes gap

    // Scroll to the "real" first item
    container.scrollLeft = itemWidth * cloneCount;

    function scroll(direction) {
      const scrollAmount = direction === 'next' ? itemWidth : -itemWidth;
      container.scrollBy({ left: scrollAmount, behavior: 'smooth' });

      // Fix jump when reaching clones
      setTimeout(() => {
        const maxScroll = container.scrollWidth - container.clientWidth;
        if (direction === 'next' && container.scrollLeft >= maxScroll - itemWidth * cloneCount) {
          container.scrollLeft = itemWidth * cloneCount;
        } else if (direction === 'prev' && container.scrollLeft <= 0) {
          container.scrollLeft = maxScroll - itemWidth * cloneCount * 2;
        }
      }, 400); // match scroll smooth time
    }

    return scroll;
  }

  // Setup for new arrivals & brands
  const scrollNew = setupInfiniteCarousel('.new-arrivals-slider');
  const scrollBrands = setupInfiniteCarousel('.brands-slider');

  function newArrivalsNext() { scrollNew('next'); }
  function newArrivalsPrev() { scrollNew('prev'); }
  function brandsNext() { scrollBrands('next'); }
  function brandsPrev() { scrollBrands('prev'); }
</script>

</body>
</html>

<?php include "footer.php"; ?>
