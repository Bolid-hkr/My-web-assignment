<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");


if (!isset($_GET['id'])) {
    echo "No order ID provided.";
    exit();
}

$order_id = (int) $_GET['id'];

// Fetching the order informations
$order_query = "SELECT * FROM orders WHERE order_id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    echo "Order not found.";
    exit();
}

// Fetching the order items
$item_query = "SELECT * FROM order_items WHERE order_id = $order_id";
$item_result = mysqli_query($conn, $item_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order #<?= $order_id ?> Details</title>
    <link rel="icon" href="images/logoimages/logo.png">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            padding: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            max-width: 900px;
            margin: 0 auto;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #5e3c1f;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #fff3e5;
        }

        tr:nth-child(even) {
            background-color: #fdf7f3;
        }

        a.button {
            background-color: #d86f45;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 20px;
        }

        a.button:hover {
            background-color: #b95530;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_orders.php" class="button">← Back to Orders</a>

        <h2>Order #<?= $order_id ?> Details</h2>
        <p><strong>Customer:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
        <p><strong>Phone:</strong> <?= $order['phone'] ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
        <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
        <p><strong>Date:</strong> <?= $order['order_date'] ?></p>

        <h3>Items</h3>
        <table>
            <thead>
                <tr>
                    <th>Cake Name</th>
                    <th>Quantity</th>
                    <th>Price (each)</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                while ($item = mysqli_fetch_assoc($item_result)):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['cake_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>Rs <?= number_format($item['price'], 2) ?></td>
                        <td>Rs <?= number_format($subtotal, 2) ?></td>
                    </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>Rs <?= number_format($total, 2) ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
