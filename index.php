<?php
session_start();

// Redirect to public homepage if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SRMTS - Dashboard Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        header {
            background-color: #007BFF;
            padding: 20px;
            color: white;
        }

        h1 {
            margin: 0;
        }

        .welcome {
            margin-top: 30px;
            font-size: 18px;
            color: #333;
        }

        .nav-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 40px;
        }

        .nav-card {
            background-color: #ffffff;
            padding: 20px 30px;
            border: 2px solid #007BFF;
            border-radius: 10px;
            width: 250px;
            text-align: center;
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .nav-card:hover {
            background-color: #007BFF;
            color: white;
        }

        footer {
            background-color: #f1f1f1;
            color: #666;
            padding: 15px;
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>📦 Smart Raw Material Tracking System</h1>
</header>

<p class="welcome">Welcome <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Choose an action below:</p>

<div class="nav-container">
    <a class="nav-card" href="pages/dashboard.php">📊 Dashboard</a>
    <a class="nav-card" href="pages/add_material.php">➕ Add New Material</a>
    <a class="nav-card" href="pages/stock_list.php">📋 Material Stock List</a>
    <a class="nav-card" href="pages/issue_material.php">📤 Issue Material</a>
    <a class="nav-card" href="pages/issued_log.php">🕒 Issued Material Log</a>
</div>

<footer>
    &copy; <?= date('Y') ?> SRMTS | Developed by Trayambak Kumar Dewangan
</footer>

</body>
</html>
