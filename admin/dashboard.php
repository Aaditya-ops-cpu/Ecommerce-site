<?php
session_start();
require '../includes/db_connect.php';
require '../includes/functions.php';

if (!isAdminLoggedIn()) {
    redirect('index.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .card { padding: 20px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 20px; }
        .menu { display: flex; gap: 15px; margin-bottom: 20px; }
        .menu a { padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?> | 
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
    </div>

    <div class="card">
        <h2>Quick Stats</h2>
        <?php
        $products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        ?>
        <p>Total Products: <?= $products ?></p>
        <p>Total Users: <?= $users ?></p>
    </div>
</body>
</html>