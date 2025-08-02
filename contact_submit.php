<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials
$host = "localhost";
$user = "root";
$pass = "";
$db   = "srms_db";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (!empty($name) && !empty($email) && !empty($message)) {
        $conn = new mysqli($host, $user, $pass, $db);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "Thank you for contacting us!";
        } else {
            echo "Something went wrong!";
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "Please fill all fields.";
    }
} else {
    // If someone accesses this page directly, without submitting the form
    echo "Only POST allowed";
}
?>
