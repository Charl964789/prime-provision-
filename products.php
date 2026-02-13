<?php
include "../includes/db.php";
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Food Essentials Prices | Prime Provisions</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="header">
  <h1>Prime Provisions</h1>
  
  <nav>
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="contact.php">Contact Us</a>
  </nav>
</header>

<section class="products">
  <h2>Available Food Essentials & Prices</h2>
</section>
<section class="products-section">
  <h2 class="section-title">Available Products</h2>

<?php
include "../includes/db.php";
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>

<div class="grid">
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
  <div class="card">
    <img src="../assets/image/food/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
    <p class="price">₦<?php echo number_format($row['price']); ?></p>
    <p><?php echo htmlspecialchars($row['description']); ?></p>
    <a class="btn-product"
             href="https://wa.me/2347065753503?text=<?php
               echo urlencode('Hello, I want to buy ' . $row['name']);
             ?>"
             target="_blank">
             Order on WhatsApp
          </a>
  </div>
<?php } ?>
</div>


  <div class="products-grid">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="product-card">

        <?php if (!empty($row['image'])) { ?>
          <img src="../assets/images/products/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <?php } ?>

        <div class="product-info">
          <h3><?php echo htmlspecialchars($row['name']); ?></h3>
          <p class="price">₦<?php echo number_format($row['price']); ?></p>
          <p class="category"><?php echo htmlspecialchars($row['category']); ?></p>

          
        </div>

      </div>
    <?php } ?>
  </div>
</section>

</body>
</html>


