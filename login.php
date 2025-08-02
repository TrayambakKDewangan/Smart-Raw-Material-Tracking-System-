<?php
include 'config/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $unique_id = trim($_POST['username']); // use unique ID
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE unique_id = ?");
    $stmt->bind_param("s", $unique_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['unique_id'] = $user['unique_id'];
            header("Location: pages/dashboard.php");
            exit();
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ Unique ID not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | SRMTS</title>
  <style>
    :root {
      --primary: #5b5b5b;
      --accent: #ee8244;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f1f1f1;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background: white;
      padding: 40px;
      width: 400px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      animation: fadeIn 1s ease;
    }

    .login-container img {
      height: 70px;
      margin-bottom: 20px;
    }

    h2 {
      color: var(--primary);
      margin-bottom: 20px;
    }

    input[type="text"],
    input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: var(--accent);
      outline: none;
    }

    input[type="submit"] {
      background: var(--accent);
      color: white;
      padding: 10px 30px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      transition: background 0.3s ease, transform 0.2s;
    }

    input[type="submit"]:hover {
      background: #d66e2f;
      transform: scale(1.05);
    }

    a {
      color: var(--accent);
      text-decoration: none;
    }

    .error {
      color: red;
      margin-top: 15px;
      font-weight: bold;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 480px) {
      .login-container {
        width: 90%;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

<div class="login-container">
  <img src="assets/img/MSPL1.png" alt="MSPL Logo">
  <h2>Login to SRMTS</h2>

  <form method="POST">
    <input type="text" name="username" placeholder="Enter Your Unique ID" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="submit" value="Login">
  </form>

  <p style="margin-top: 15px;">New user? <a href="register.php">Register</a></p>

  <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
