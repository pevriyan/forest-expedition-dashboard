<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Dashboard</title>

  <link rel="stylesheet" href="style.css">

  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="leaves">
  <span>🍂</span>
  <span>🍁</span>
  <span>🍃</span>
  <span>🍂</span>
  <span>🍁</span>
  <span>🍃</span>
  <span>🍁</span>
  <span>🍃</span>
</div>

<!-- NAVBAR -->
<nav class="navbar">

  <div class="logo">
    🌲 Forest Expedition
  </div>

  <ul class="nav-menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="input.php">Input Data</a></li>
    <li><a href="explorer.php">Explorer Data</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="index.php">Logout</a></li>
  </ul>

</nav>

  </div>

  <!-- WEATHER CARD -->

<section class="weather-section">

  <div class="weather-card glass">

    <div class="weather-left">

      <h2>
        <i class="fa-solid fa-cloud"></i>
        Forest Weather
      </h2>

      <p>
        Thick Fog In Deep Forest
      </p>

    </div>

    <div class="weather-right">

      <div class="weather-icon">
        🌫️
      </div>

      <h1>20°C</h1>

    </div>

  </div>

</section>

<!-- HERO -->
<section class="hero">

  <div class="hero-box glass">

    <h1>Forest Expedition</h1>

    <p>
      🌲Welcome to forest expedition dashboard
      Advance survival monitoring system 
      Designed
      for tracking forest exploration missions,
      equiqment management, and expedition analytics🌲
    </p>

  </div>

</section>

<!-- MENU -->
<section class="menu-grid">

  <a href="input.php" class="menu-card glass">
    <i class="fa-solid fa-pen"></i>
    <h2>Input Data</h2>
  </a>

  <a href="explorer.php" class="menu-card glass">
    <i class="fa-solid fa-table"></i>
    <h2>Explorer Data</h2>
  </a>

  <a href="gallery.php" class="menu-card glass">
    <i class="fa-solid fa-image"></i>
    <h2>Gallery</h2>
  </a>

  <a href="about.php" class="menu-card glass">
    <i class="fa-solid fa-circle-info"></i>
    <h2>About</h2>
  </a>

</section>

<footer>
  © 2026 Forest Expedition Dashboard | Designed by Pebriyan
</footer>
</html>