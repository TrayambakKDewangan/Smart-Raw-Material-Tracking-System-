<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

function sendUserIDEmail($to_email, $to_name, $user_id) {
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'raghavdew165@gmail.com';           // your Gmail
        $mail->Password   = 'hehu xhld lgdk rtdm';     // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email details
        $mail->setFrom('raghavdew165@gmail.com', 'SRMTS');
        $mail->addAddress($to_email, $to_name);
        $mail->Subject = 'Your SRMTS User ID';
        $mail->Body    = "Hello $to_name,\n\nThank you for registering on SRMTS.\nYour User ID is: $user_id\n\nUse this ID to log in.\n\nRegards,\nSRMTS Team";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
