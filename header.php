<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
          <li><a href="contactus.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'contactus.php') ? 'class="active"' : ''; ?>>Contact</a></li>
          <li><a href="aboutus.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'aboutus.php') ? 'class="active"' : ''; ?>>About Us</a></li>
        </ul>
      </div>
      <div class="right-section">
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
                <button type="submit" class="user-dropdown-item">Log Out</button>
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
      onclick="<?php echo isset($_SESSION['user_id'])
          ? "window.location.href='cart.php'"
          : "openLoginModal('Please login to view your cart')"; ?>">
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
      <p id="loginModalMessage" class="login-modal-message" style="display:none;"></p>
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
    // User dropdown toggle
    const userBtn = document.getElementById('userBtn');
    const userDropdown = document.getElementById('userDropdown');

    userBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      userDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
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
      const msgEl = document.getElementById('loginModalMessage');
      msgEl.style.display = 'none';
      msgEl.textContent = '';
    }

    function openLoginModal(message) {
      closeAllModals();
      const msgEl = document.getElementById('loginModalMessage');
      if (message) {
        msgEl.textContent = message;
        msgEl.style.display = 'block';
      } else {
        msgEl.style.display = 'none';
      }
      loginModal.style.display = 'block';
      loginModal.setAttribute('aria-hidden', 'false');
    }

    if (loginBtn) {
      loginBtn.addEventListener('click', () => openLoginModal());
    }

    // If we were redirected here because a protected page requires login
    // (e.g. login.php?..., cart.php, checkout.php, orders.php), open the
    // login modal automatically instead of leaving the user guessing.
    if (new URLSearchParams(window.location.search).get('login') === 'required') {
      openLoginModal('Please login to continue.');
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
        userDropdown.classList.remove('active');
      }
    });
  </script>