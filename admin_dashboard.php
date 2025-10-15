<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Counting the total orders placed since the begining
$res_orders = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$total_orders = mysqli_fetch_assoc($res_orders)['total'];

// Counting total registered ssers
$res_users = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total_users = mysqli_fetch_assoc($res_users)['total'];

// Counting amount of cakes in the database
$res_cakes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cakes");
$total_cakes = mysqli_fetch_assoc($res_cakes)['total'];

// The total revenue
$res_revenue = mysqli_query($conn, "SELECT SUM(total_price) AS revenue FROM orders");
$revenue_row = mysqli_fetch_assoc($res_revenue);
$total_revenue = isset($revenue_row['revenue']) ? $revenue_row['revenue'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif;
             padding: 30px; 
             background: #f9f9f9;
            background-image:url('images/background/backdash.jpg');
            background-size:cover;
        }
        .dashboard { display: grid;
             grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
             gap: 20px; }
        .card {
            background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h2 { margin: 0; font-size: 32px; }
        .card p { margin: 5px 0; font-size: 18px; color: #666; }
        .links { margin-top: 30px; }
        .links a {
            margin-right: 15px; text-decoration: none; background: #333; color: white;
            padding: 10px 15px; border-radius: 6px;
        }
    </style>
    <link rel="icon" href="images/logoimages/logo.png">

</head>
<body>
    <h1>🍰 Admin Dashboard</h1>

    <div class="dashboard">
        <div class="card">
            <h2><?= $total_orders ?></h2>
            <p>Total Orders</p>
        </div>
        <div class="card">
            <h2><?= $total_users ?></h2>
            <p>Total Users</p>
        </div>
        <div class="card">
            <h2><?= $total_cakes ?></h2>
            <p>Total Cakes</p>
        </div>
        <div class="card">
            <h2>MUR<?= number_format($total_revenue, 2) ?></h2>
            <p>Total Revenue</p>
        </div>
    </div>

    <div class="links">
        <a href="admin_cakes.php">🧁 Manage Cakes</a>
        <a href="admin_orders.php">📦 Manage Orders</a>
        <a href="admin_add_cake.php">+ Add Cake</a>
        <a href="admin_messages.php" class="button">📬 View Messages</a>
    </div>
</body>
</html>
