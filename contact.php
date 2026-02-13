<?php if (isset($_GET['success'])): ?>
  <p style="color: green;">Message sent successfully. We’ll get back to you soon.</p>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
  <p style="color: red;">Message not sent. Please try again later.</p>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us | Prime Provisions</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="header">
  <h1>Prime Provisions</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Food Essentials</a>
    <a href="about.php">About</a>
  </nav>
</header>

<section class="page">
  <h2>Contact Us</h2>

  <p>
    Need to place an order or ask about prices?
    You can reach us through any of the options below.
  </p>

  <ul class="contact-list">
    <li><strong>📞 Phone:</strong> 07065753503</li>
    <li><strong>💬 WhatsApp:</strong> 07018743419</li>
    <li><strong>📍 Location:</strong> Nigeria</li>
  </ul>

  <a href="https://wa.me/2347065753503" class="btn whatsapp">
    Chat on WhatsApp
  </a>

  <h3>Send Us a Message</h3>

<section class="contact-section">
  <div class="contact-container">
    <h2>Contact Prime Provisions</h2>
    <p class="contact-intro">
      Have questions or need to place an order?      Send us a message and we’ll respond promptly.
    </p>
   <form action="send_message.php" method="POST" class="contact-form">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" required>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required>
      </div>

      <div class="form-group">
        <label>Your Message</label>
        <textarea name="message" rows="5" required></textarea>
      </div>

      <button type="submit" class="btn-submit">Send Message</button>
    </form>
  </div>
</section>

</body>
</html>