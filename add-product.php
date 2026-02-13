<?php
include "../includes/db.php";

if (isset($_POST['add'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $description = $_POST['description'];
  $image = $_POST['image'];

  mysqli_query($conn, "INSERT INTO products (name, price, description, image)
  VALUES ('$name', '$price', '$description', '$image')");
}
?>

<form method="post">
  <input type="text" name="name" placeholder="Product name" required><br><br>
  <input type="number" name="price" placeholder="Price" required><br><br>
  <input type="text" name="description" placeholder="Description"><br><br>
  <input type="text" name="image" placeholder="image.jpg"><br><br>
  <button name="add">Add Product</button>
</form>
