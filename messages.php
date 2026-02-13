<?php
include "../includes/auth.php";
include "../includes/db.php";

$result = mysqli_query(
  $conn,
  "SELECT * FROM messages ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Messages | Admin</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="dashboard">
  <h2>Customer Messages</h2>

  <table class="table">
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Message</th>
      <th>Date</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
        <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
      </tr>
    <?php } ?>
  </table>

  <br>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
