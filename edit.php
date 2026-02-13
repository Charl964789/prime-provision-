<?php
include "../../includes/auth.php";
include "../../includes/db.php";

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: list.php");
  exit;
}

$product = mysqli_fetch_assoc(
  mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
);

$message = "";

if (isset($_POST['update_product'])) {
  $name = trim($_POST['name']);
  $price = trim($_POST['price']);
  $category = trim($_POST['category']);

  $imageName = $product['image'];

  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file(
      $_FILES['image']['tmp_name'],
      "../../assets/images/products/" . $imageName
    );
  }

  $stmt = $conn->prepare(
    "UPDATE products SET name=?, price=?, category=?, image=? WHERE id=?"
  );
  $stmt->bind_param("sdssi", $name, $price, $category, $imageName, $id);
  $stmt->execute();

  $message = "Product updated successfully";

  // Refresh product data
  $product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
  );
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>

<div class="dashboard">
  <h2>Edit Foodstuff</h2>

  <?php if ($message): ?>
    <p class="success"><?php echo $message; ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="form">
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>">
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>">
    <input type="text" name="category" value="<?php echo htmlspecialchars($product['category']); ?>">

    <?php if ($product['image']): ?>
      <img src="../../assets/images/products/<?php echo $product['image']; ?>" width="100">
    <?php endif; ?>

    <input type="file" name="image">
    <button type="submit" name="update_product">Update Product</button>
  </form>

  <br>
  <a href="list.php">← Back to Products</a>
</div>

</body>
</html>
