<?php
session_start();

$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Melody Strings - Guitar Shop</title>
  <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Premium guitars and musical instruments at Melody Strings'; ?>">
  <link rel="icon" type="image/x-icon" href="/favicon.ico">
  <link rel="stylesheet" href="./CSS/header.css">
  <style>
  
    </style>
</head>
<body>
<div class="top-bar">
  <div class="top-bar-right">
    <a href="#">Contact</a>
    <span>|</span>
    <a href="return.php">Return Policy</a>
  </div>
</div>
<header class="header">
    <nav class="nav-container">
      <div class="left-section">
        <div class="TOGETHER-name-logo">
          <div class="Logo">
            <a href="index.php"><img src="./ASSETS/guitarlogo.png" alt="Melody Strings Logo" /></a>
          </div>
          <div class="web-name">
            <span class="brand-red">Melody</span>
                        <span class="brand-gray">Strings</span>
          </div>
        </div>
        <ul class="nav-links">
          <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>Home</a></li>
          <li><a href="products.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'products.php') ? 'class="active"' : ''; ?>>Products</a></li>
          <li><a href="brand.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'brand.php') ? 'class="active"' : ''; ?>>Brands</a></li>
          <li><a href="contactus.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'class="active"' : ''; ?>>Contact</a></li>
          <li><a href="aboutus.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'class="active"' : ''; ?>>About Us</a></li>
        </ul>
      </div>
      <div class="right-section">
        <div class="search-container">
          <button class="icon-btn" id="searchBtn" aria-label="Search">
            <svg class="search-icon" viewBox="0 0 24 24" role="img" aria-hidden="true">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
          </button>
          <div class="search-bar" id="searchBar">
            <form action="search.php" method="GET" class="search-form">
              <input type="search" name="q" placeholder="Search guitars, brands..." class="search-input" aria-label="Search products">
              <button type="submit" class="search-submit">Search</button>
            </form>
          </div>
        </div>

        <!-- User Account Container -->
        <div class="user-container">
          <button class="icon-btn" id="userBtn" aria-label="User Account">
            <svg class="user-icon" viewBox="0 0 24 24" role="img" aria-hidden="true">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
              <circle cx="12" cy="7" r="4" />
            </svg>
          </button>
          <div class="user-dropdown" id="userDropdown">
            <?php if (isset($_SESSION['username'])): ?>
              <div class="username-display">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></div>
              <a href="profile.php" class="user-dropdown-item">My Profile</a>
              <a href="orders.php" class="user-dropdown-item">My Orders</a>
              <hr class="user-dropdown-divider">
              <form method="POST" action="logout.php" style="margin: 0;">
                <button type="submit" class="user-dropdown-item">Sign Out</button>
              </form>
            <?php else: ?>
              <button class="user-dropdown-item" id="loginBtn">Login</button>
              <button class="user-dropdown-item" id="signupBtn">Sign Up</button>
            <?php endif; ?>
          </div>
        </div>


        <?php

$cart = $_SESSION['cart'] ?? [];
$totalCartQty = 0;
foreach ($cart as $qty) {
    $totalCartQty += $qty;
}
?>

        <!-- Cart Button -->
   <button 
      class="icon-btn" 
      id="cartBtn" 
      aria-label="Shopping Cart" 
      onclick="window.location.href='cart.php'">
      <svg class="cart-icon" viewBox="0 0 24 24" role="img" aria-hidden="true">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
          </svg>
      <?php if ($totalCartQty > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
          <?= $totalCartQty ?>
          <span class="visually-hidden">items in cart</span>
        </span>
      <?php endif; ?>
    </button>


        <button class="mobile-menu" id="mobileMenuBtn" aria-label="Open mobile menu">
          <svg class="hamburger" viewBox="0 0 24 24" role="img" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
          </svg>
        </button>
      </div>
    </nav>
  </header>

  <!-- LOGIN MODAL -->
  <div id="loginModal" class="modal" aria-hidden="true" role="dialog" aria-labelledby="loginTitle">
    <div class="modal-content">
      <button class="close-btn" id="closeLoginBtn" aria-label="Close login modal">&times;</button>
      <h2 id="loginTitle">Login to Melody Strings</h2>
      <form action="login.php" method="POST">
        <label for="loginEmail">Email:</label>
        <input type="email" id="loginEmail" name="email" required placeholder="Enter your email" />
        <label for="loginPassword">Password:</label>
        <input type="password" id="loginPassword" name="password" required placeholder="Enter your password" />
        <button type="submit" class="submit-btn">Login</button>
      </form>
      <div class="modal-footer">
        Don't have an account? <button type="button" id="openSignupFromLogin">Sign up</button>
      </div>
    </div>
  </div>

  <!-- SIGNUP MODAL -->
  <div id="signupModal" class="modal" aria-hidden="true" role="dialog" aria-labelledby="signupTitle">
    <div class="modal-content">
      <button class="close-btn" id="closeSignupBtn" aria-label="Close signup modal">&times;</button>
      <h2 id="signupTitle">Sign up for Melody Strings</h2>
      <form action="signup.php" method="POST">
        <label for="signupName">Name:</label>
        <input type="text" id="signupName" name="name" required placeholder="Enter your name" />
        <label for="signupEmail">Email:</label>
        <input type="email" id="signupEmail" name="email" required placeholder="Enter your email" />
        <label for="signupPassword">Password:</label>
        <input type="password" id="signupPassword" name="password" required placeholder="Create a password" />
        <button type="submit" class="submit-btn">Sign Up</button>
      </form>
      <div class="modal-footer">
        Already have an account? <button type="button" id="openLoginFromSignup">Login</button>
      </div>
    </div>
  </div>

  <script>
    // Search bar toggle
    const searchBtn = document.getElementById('searchBtn');
    const searchBar = document.getElementById('searchBar');

    searchBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      searchBar.classList.toggle('active');
      userDropdown.classList.remove('active');
      if (searchBar.classList.contains('active')) {
        searchBar.querySelector('.search-input').focus();
      }
    });

    // User dropdown toggle
    const userBtn = document.getElementById('userBtn');
    const userDropdown = document.getElementById('userDropdown');

    userBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      userDropdown.classList.toggle('active');
      searchBar.classList.remove('active');
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
      if (!searchBtn.contains(e.target) && !searchBar.contains(e.target)) {
        searchBar.classList.remove('active');
      }
      if (!userBtn.contains(e.target) && !userDropdown.contains(e.target)) {
        userDropdown.classList.remove('active');
      }
    });

    // Modal functionality
    const loginBtn = document.getElementById('loginBtn');
    const signupBtn = document.getElementById('signupBtn');
    const loginModal = document.getElementById('loginModal');
    const signupModal = document.getElementById('signupModal');
    const closeLoginBtn = document.getElementById('closeLoginBtn');
    const closeSignupBtn = document.getElementById('closeSignupBtn');
    const openSignupFromLogin = document.getElementById('openSignupFromLogin');
    const openLoginFromSignup = document.getElementById('openLoginFromSignup');

    function closeAllModals() {
      loginModal.style.display = 'none';
      signupModal.style.display = 'none';
      loginModal.setAttribute('aria-hidden', 'true');
      signupModal.setAttribute('aria-hidden', 'true');
      userDropdown.classList.remove('active');
    }

    if (loginBtn) {
      loginBtn.addEventListener('click', () => {
        loginModal.style.display = 'block';
        loginModal.setAttribute('aria-hidden', 'false');
        closeAllModals();
        loginModal.style.display = 'block';
        loginModal.setAttribute('aria-hidden', 'false');
      });
    }

    if (signupBtn) {
      signupBtn.addEventListener('click', () => {
        signupModal.style.display = 'block';
        signupModal.setAttribute('aria-hidden', 'false');
        closeAllModals();
        signupModal.style.display = 'block';
        signupModal.setAttribute('aria-hidden', 'false');
      });
    }

    if (closeLoginBtn) {
      closeLoginBtn.addEventListener('click', closeAllModals);
    }

    if (closeSignupBtn) {
      closeSignupBtn.addEventListener('click', closeAllModals);
    }

    if (openSignupFromLogin) {
      openSignupFromLogin.addEventListener('click', () => {
        loginModal.style.display = 'none';
        signupModal.style.display = 'block';
        loginModal.setAttribute('aria-hidden', 'true');
        signupModal.setAttribute('aria-hidden', 'false');
      });
    }

    if (openLoginFromSignup) {
      openLoginFromSignup.addEventListener('click', () => {
        signupModal.style.display = 'none';
        loginModal.style.display = 'block';
        signupModal.setAttribute('aria-hidden', 'true');
        loginModal.setAttribute('aria-hidden', 'false');
      });
    }

    // Close modals on outside click
    window.onclick = function(event) {
      if (event.target === loginModal) {
        closeAllModals();
      }
      if (event.target === signupModal) {
        closeAllModals();
      }
    }

    // Close modals on escape key
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closeAllModals();
        searchBar.classList.remove('active');
        userDropdown.classList.remove('active');
      }
    });
  </script>
