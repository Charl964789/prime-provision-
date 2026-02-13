<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require 'includes/db.php';

require 'vendor/phpmailer/PHPMailer.php';
require 'vendor/phpmailer/SMTP.php';
require 'vendor/phpmai$stmt = $conn->prepare(
  "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $name, $email, $message);
$stmt->execute();
ler/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';''
        $mail->SMTPAuth = true;
        $mail->Username = 'charlesinnocent333@gmail.com'; // CHANGE
        $mail->Password = 'APP_PASSWORD'; // CHANGE
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Email headers
        $mail->setFrom('charlesinnocent333@gmail.com', 'Prime Provisions');
       $mail->addAddress('charlesinnocent333@gmail.com', 'Prime Provisions Admin');
 // CHANGE
        $mail->addReplyTo($email, $name);

        // Email content
        $mail->isHTML(false);
        $mail->Subject = 'New Contact Message - Prime Provisions';
        $mail->Body =
            "Name: $name\n" .
            "Email: $email\n\n" .
            "Message:\n$message";

        $mail->send();
        header("Location: contact.php?success=1");

    } catch (Exception $e) {
        header("Location: contact.php?error=1");
    }
}

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $message = htmlspecialchars($_POST['message']);

  $to = "yourmotheremail@example.com"; // CHANGE THIS
  $subject = "New Message from Prime Provisions Website";

  $body = "
  Name: $name\n
  Email: $email\n
  Message:\n$message
  ";

  $headers = "From: $email";

  if (mail($to, $subject, $body, $headers)) {
    echo "<script>alert('Message sent successfully!'); window.location='contact.php';</script>";
  } else {
    echo "<script>alert('Message failed. Try again later.'); window.location='contact.php';</script>";
  }
}
