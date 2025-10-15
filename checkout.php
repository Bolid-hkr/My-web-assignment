<?php
session_start();

// If the user is not logged in, send them to the login pagj9e
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


// if the cart is empty or not set, send them back to the cart page
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Mille Little Bakery</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fffaf5;
            border-radius: 10px;
        }

        .checkout-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .checkout-container label {
            display: block;
            margin: 10px 0 5px;
        }

        .checkout-container input,
        .checkout-container textarea {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .checkout-container button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            background-color: #e09dc3;
            color: white;
            font-weight: bold;
            border-radius: 30px;
            cursor: pointer;
        }

        .checkout-container button:hover {
            background-color: #d159a7;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>
    <form action="process_order.php" method="post">
        <label for="fullname">Full Name:</label>
        <input type="text" name="fullname" required>

        <label for="phone">Phone Number:</label>
        <input type="text" name="phone" required>

        <label for="address">Delivery Address:</label>
        <textarea name="address" rows="4" required></textarea>

        <p><strong>Total Amount:</strong> Rs 
        <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            echo number_format($total, 2);
        ?>
        </p>

        <button type="submit">Place Order</button>
    </form>
</div>

</body>
</html>
