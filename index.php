<?php
include "../includes/db.php";

$featured = mysqli_query(
  $conn,
  "SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 6"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Prime Provisions | QualityFood Essentials</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
  <h1>Welcome to Prime Provisions</h1>
<p class="tagline">
  Your trusted source for quality groceries 
</p>

  <nav>
    <a href="products.php">Food Essentials</a>
    <a href="about.php">About Us</a>
    <a href="contact.php">Contact Us</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <h2>Quality Food Essentials at Affordable Prices</h2>
    <p>
Prime Provisions is a reliable grocery store providing high-quality food products
at affordable prices. We serve households and small businesses with carefully
selected groceries you can trust.
</p>

  <p>Rice • Beans • Garri • Oil • More</p>

  <a href="products.php" class="btn">View Prices</a>
  <a href="contact.php" class="btn">Contact Us</a>
  <a href="https://wa.me/2347065753503" class="btn whatsapp">
    Order on WhatsApp
  </a>
</section>

<!-- FEATURED -->
<section class="featured">
  <h2>Popular Food Essentials</h2>

  <div class="grid">

    <div class="card">
      <img src="../assets/image/food/rice.jpg" alt="Rice">
      <h3>Rice</h3>
      <p class="price">₦78,000</p>
      <p>50kg • 25kg • 10kg • 5kg</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/beans.jpg" alt="Beans">
      <h3>Beans</h3>
      <p class="price">₦2,500</p>
      <p>Brown & White</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/garri.jpg" alt="Garri">
      <h3>Garri</h3>
      <p class="price">₦1,800</p>
      <p>Ijebu & Yellow</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/oil.jpg" alt="Vegetable Oil">
      <h3>Vegetable Oil</h3>
      <p class="price">₦3,200</p>
      <p>Pure & Healthy</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/tomatoes.jpg" alt="Tomatoes">
      <h3>Tomatoes</h3>
      <p class="price">₦ 7</p>
      <p>Tin & Sachets cartons</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/semo.jpg" alt="Semovita and Wheat">
      <h3>Semovita & Wheat</h3>
      <p class="price">₦3</p>
      <p>Bags & Sachets</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/palm-oil.jpg" alt="Palm Oil">
      <h3>Palm Oil</h3>
      <p class="price">₦1,500</p>
      <p>Village Oil</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/spices.jpg" alt="Spices">
      <h3>Spices</h3>
      <p class="price">₦200</p>
      <p>Tasty Meal & Chicken</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/maggi.jpg" alt="Maggi Cubes">
      <h3>Maggi Cubes & Powder</h3>
      <p class="price">₦1500</p>
      <p>Star • Mr Chef • More</p>
    </div>

    <div class="card">
      <img src="../assets/image/food/salt.jpg" alt="Salt">
      <h3>Salt</h3>
      <p class="price">₦400</p>
    
      <p>Quality Cooking Salt</p>
    </div>

  </div>
</section>


<!-- WHY US -->
<section class="why-us">
  <h2>Why Buy From Us?</h2>
  <ul>
    <li>✔ Affordable prices</li>
    <li>✔ Fresh and quality Food Essentials</li>
    <li>✔ Trusted Nigerian seller</li>
    <li>✔ Fast WhatsApp response</li>
  </ul>
</section>

<!-- CTA -->
<section class="cta">
  <h2>Ready to Order?</h2>
  <a href="https://wa.me/2347065753503" class="btn whatsapp">
    Chat on WhatsApp
  </a>
</section>

</body>
</html>
