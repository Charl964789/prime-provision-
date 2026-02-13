<?php
include "../../includes/auth.php";
include "../../includes/db.php";

$id = $_GET['id'] ?? null;

if (!$id) {
  header("Location: list.php");
  exit;
}

// Get product info (for image)
$result = mysqli_query($conn, "SELECT image FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

// Delete image file if it exists
if ($product && $product['image']) {
  $imagePath = "../../assets/images/products/" . $product['image'];
  if (file_exists($imagePath)) {
    unlink($imagePath);
  }
}

// Delete product from database
mysqli_query($conn, "DELETE FROM products WHERE id = $id");

// Redirect back
header("Location: list.php");
exit;
