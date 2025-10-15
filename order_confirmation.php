<?php
session_start();
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation - Mille's Little Bakery</title>
</head>
<body>
    <h2>Thank You for Your Order!</h2>

    <?php if ($order_id): ?>
        <p>Your order (ID: <strong>#<?= $order_id ?></strong>) has been placed successfully.</p>
    <?php else: ?>
        <p>Your order has been placed.</p>
    <?php endif; ?>

    <a href="index.php">Back to Home</a>
</body>
</html>
