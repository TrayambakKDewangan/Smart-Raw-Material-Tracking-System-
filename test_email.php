<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    // SMTP Setup
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'your_email@gmail.com';        // 🔁 Your Gmail
    $mail->Password   = 'your_app_password';           // 🔁 Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Sender & Recipient
    $mail->setFrom('your_email@gmail.com', 'SRMTS');
    $mail->addAddress('receiver_email@gmail.com', 'Receiver');  // 🔁 Change to your test receiver

    // Content
    $mail->Subject = '📨 SRMTS Test Email';
    $mail->Body    = "✅ This is a test email sent from SRMTS using PHPMailer and Gmail SMTP.";

    $mail->send();
    echo "✅ Test email sent successfully!";
} catch (Exception $e) {
    echo "❌ Email could not be sent. Error: {$mail->ErrorInfo}";
}
?>
