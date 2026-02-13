<?php
include "../../includes/auth.php";
include "../../includes/db.php";

$message = "";
$error = "";

if (isset($_POST['add_product'])) {

    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $category = trim($_POST['category']);

    if ($name === "" || $price === "") {
        $error = "Product name and price are required.";
    }

    // IMAGE UPLOAD
    $imageName = null;

    if (!$error && !empty($_FILES['image']['name'])) {

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        $originalName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedTypes)) {
            $error = "Only JPG, JPEG, PNG or WEBP images are allowed.";
        } else {
            $imageName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $originalName);
            $uploadPath = "../../assets/image/food/" . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $error = "Image upload failed. Try again.";
            }
        }
    }

    // SAVE TO DATABASE
    if (!$error) {
        $stmt = $conn->prepare(
            "INSERT INTO products (name, price, category, image) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("sdss", $name, $price, $category, $imageName);

        if ($stmt->execute()) {
            $message = "Product added successfully ✔";
        } else {
            $error = "Database error. Product not added.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product | Prime Provisions Admin</title>
  <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>

<div class="dashboard">

  <h2>Add Food Essentials</h2>

  <?php if ($message): ?>
    <p class="success"><?php echo $message; ?></p>
  <?php endif; ?>

  <?php if ($error): ?>
    <p class="error"><?php echo $error; ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="form">

    <label>Product Name</label>
    <input type="text" name="name" placeholder="e.g. Rice 50kg" required>

    <label>Price (₦)</label>
    <input type="number" step="0.01" name="price" placeholder="e.g. 78000" required>

    <label>Category</label>
    <input type="text" name="category" placeholder="e.g. Grains, Oil, Spices">

    <label>Product Image</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" name="add_product">Add Product</button>
  </form>

  <br>
  <a href="../dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>
