<?php
// Include the PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // or include the path if you downloaded PHPMailer manually

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP(); // Set mailer to use SMTP
    $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through (use your SMTP server)
    $mail->SMTPAuth = true; // Enable SMTP authentication
    $mail->Username = 'arjun.intellistall@gmail.com'; // SMTP username
    $mail->Password = 'anombfilpnziwvar'; // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
    $mail->Port = 587; // TCP port to connect to

    //Recipients
    $mail->setFrom('your_email@example.com', 'Your Name');
    $mail->addAddress('arjun.intellistall@gmail.com', 'Recipient Name'); // Add a recipient

    // Content
    $mail->isHTML(true); // Set email format to HTML
    $mail->Subject = 'Test Email';
    $mail->Body    = 'This is a <b>test</b> email sent using SMTP in PHP with PHPMailer.';
    $mail->AltBody = 'This is a test email sent using SMTP in PHP with PHPMailer.';

    $mail->send(); // Send the email
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
