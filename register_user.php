<?php
include '../config/db_connect.php';

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

function sendUserIDEmail($to_email, $to_name, $user_id) {
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'raghavdew165@gmail.com';            // 🔁 Replace with your Gmail
        $mail->Password   = 'atxdtptakbfheozu';               // 🔁 Replace with your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender and Recipient
        $mail->setFrom('your_email@gmail.com', 'SRMTS');
        $mail->addAddress($to_email, $to_name);

        // Email Content
        $mail->Subject = 'Your SRMTS User ID';
        $mail->Body    = "Hello $to_name,\n\nThank you for registering on SRMTS.\nYour User ID is: $user_id\n\nUse this ID to log in.\n\nRegards,\nSRMTS Team";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if ($conn->query($sql) === TRUE) {
        $user_id = $conn->insert_id;

        // Send email with user ID
        if (sendUserIDEmail($email, $name, $user_id)) {
            echo "<script>alert('✅ Registration successful! Your User ID has been sent to your email.'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Registered, but failed to send email.');</script>";
        }

    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
