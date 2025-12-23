<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Melody Strings - Guitar Shop</title>
  <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Premium guitars and musical instruments at Melody Strings'; ?>">
  <style>
    body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
        Ubuntu, Cantarell, sans-serif;
  margin: 0;
  padding: 0;
}
.header {
      margin: 0px;
      padding: 0;
      box-sizing: border-box;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
        Ubuntu, Cantarell, sans-serif;
      background-color:rgb(177, 175, 175);
    }
    .top-bar {
  background-color: #333;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
        Ubuntu, Cantarell, sans-serif;
  color: white;
  padding: 6.6px 66px;
  font-size: 14.3px;
  text-align: center;
}

    .nav-container {
      max-width: 1720px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 121px;
      gap: 22px;
    }
    .left-section {
      display: flex;
      align-items: center;
      gap: 44px;
      flex-grow: 1;
    }
    .TOGETHER-name-logo {
      display: flex;
      align-items: center;
      gap: 16.5px;
      flex-shrink: 0;
    }
    .Logo img {
      width: 60px;
      height: 60px;
      object-fit: contain;
      border-radius: 13.2px;
      cursor: pointer;
    }
    .brand-red {
    color: #dc2626;
    font-weight: bold;
    font-size: 1.5rem;
}

.brand-gray {
    color:rgb(0, 0, 0);
    font-weight: bold;
    font-size: 1.5rem;
}

  </style>
</head>
<body>
<div class="top-bar">
    <span>Empowering To Create</span>
</div>
<header class="header">
    <nav class="nav-container">
      <div class="left-section">
        <div class="TOGETHER-name-logo">
          <div class="Logo">
            <a href="index.php"><img src="../ASSETS/guitarlogo.png" alt="Melody Strings Logo" /></a>
          </div>
          <div class="web-name">
            <span class="brand-red">Melody</span>
                        <span class="brand-gray">Strings</span>
          </div>
        </div>
    </nav>
</header>