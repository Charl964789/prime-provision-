<?php
include "../../includes/auth.php";
include "../../includes/db.php";

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products | Admin</title>
  <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>

<div class="dashboard">
  <h2>All Foodstuff</h2>

  <a href="add.php">+ Add New Product</a>

  <table class="table">
    <tr>
      <th>Image</th>
      <th>Name</th>
      <th>Price (₦)</th>
      <th>Category</th>
      <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td>
          <?php if ($row['image']): ?>
            <img src="../../assets/images/products/<?php echo $row['image']; ?>" width="60">
          <?php endif; ?>
        </td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td>₦<?php echo number_format($row['price']); ?></td>
        <td><?php echo htmlspecialchars($row['category']); ?></td>
        <td>
  <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
  <a href="delete.php?id=<?php echo $row['id']; ?>"
     onclick="return confirm('Are you sure you want to delete this product?');">
     Delete
  </a>
</td>
      </tr>
    <?php 
    } ?>
  </table>

  <br>
  <a href="../dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
