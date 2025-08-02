<?php
include 'config/db_connect.php';
session_start();

function generateThreeDigitID($conn) {
    do {
        $id = rand(100, 999); // 3-digit random number
        $check = $conn->query("SELECT * FROM users WHERE unique_id = '$id'");
    } while ($check->num_rows > 0);
    return $id;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Check if username or email already exists
    $check = $conn->query("SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    if ($check->num_rows > 0) {
        $error = "⚠️ Username or Email already exists!";
    } elseif ($password !== $confirm) {
        $error = "⚠️ Passwords do not match!";
    } else {
        $unique_id = generateThreeDigitID($conn);
        $hashed = password_hash($password, PASSWORD_DEFAULT); // ✅ Use bcrypt
        $insert = "INSERT INTO users (username, email, password, unique_id) 
                   VALUES ('$username', '$email', '$hashed', '$unique_id')";

        if ($conn->query($insert) === TRUE) {
            echo "<script>
                    alert('✅ Registration successful!\\nYour Unique ID: $unique_id\\nUse this ID to login.');
                    window.location.href = 'login.php';
                  </script>";
            exit();
        } else {
            $error = "❌ Registration failed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | SRMTS</title>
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

    .register-container {
      background: white;
      padding: 40px;
      width: 420px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      animation: fadeIn 1s ease;
    }

    .register-container img {
      height: 70px;
      margin-bottom: 20px;
    }

    h2 {
      color: var(--primary);
      margin-bottom: 20px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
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
      .register-container {
        width: 90%;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

<div class="register-container">
  <img src="assets/img/MSPL1.png" alt="MSPL Logo">
  <h2>Create an Account</h2>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="password" name="confirm" placeholder="Confirm Password" required><br>
    <input type="submit" value="Register">
  </form>

  <p style="margin-top: 15px;">Already registered? <a href="login.php">Login</a></p>

  <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
