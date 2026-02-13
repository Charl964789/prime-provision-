<?php
include "../includes/auth.php";

$adminEmail = $_SESSION['admin_email'] ?? null;
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | Prime Provisions</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="dashboard">
 <h2>Welcome, <?php echo htmlspecialchars($adminEmail ?? 'Admin'); ?></h2>


  <div class="cards">
    <a href="products/list.php" class="card">
      <h3>View Products</h3>
      <p>See all Food Essentials</p>
    </a>

    <a href="products/add.php" class="card">
      <h3>Add Product</h3>
      <p>Add new Food Essentials</p>
    </a>

    <a href="logout.php" class="card logout">
      <h3>Logout</h3>
    </a>
  </div>
</div>
<a href="messages.php" class="card logout">
<h3>View Messages</h3>
</a>
</body>
</html>
