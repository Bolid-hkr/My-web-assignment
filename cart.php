<?php
session_start(); // this session will access cart data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/logoimages/logo.png">

    <style>
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #fffaf5;
        }
        table th, table td {
            padding: 12px;
            border: 1px solid #e2e2e2;
            text-align: center;
        }
        h2 {
            text-align: center;
            margin-top: 30px;
        }
        .btn {
            padding: 8px 14px;
            text-decoration: none;
            background-color: #f57c00;
            color: white;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #e65100;
        }
    </style>
</head>
<body>

<h2>Your Shopping Cart</h2>

<!-- Checking if the cart is empty  -->
<?php if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0): ?>
    <p style="text-align: center;">Your cart is empty. <a href="code1.php">Go back to shop</a></p>
<?php else: ?>
    <form method="post" action="update_cart.php"> <!-- Form for updating the cart -->
        <table>
            <thead>
                <tr>
                    <th>Cake</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0; // Initializing the total price of all items in cart
                foreach ($_SESSION['cart'] as $index => $item): // Looping through each item in the cart
                    $subtotal = $item['price'] * $item['quantity']; // Calculating the total for each item
                    $total += $subtotal; 
                ?>
                    <tr>
                        <!-- Display item details -->
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>Rs <?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <!-- Input for changing quantity -->
                            <input type="number" name="quantities[<?php echo $index; ?>]" value="<?php echo $item['quantity']; ?>" min="1">
                        </td>
                        <td>Rs <?php echo number_format($subtotal, 2); ?></td>
                        <td>
                            <!-- Button to remove item from cart -->
                            <a href="remove_from_cart.php?index=<?php echo $index; ?>" class="btn btn-danger">Remove 1</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total:</strong></td>
                    <td colspan="2"><strong>Rs <?php echo number_format($total, 2); ?></strong></td>
                </tr>
            </tbody>
        </table>
        <div style="text-align:center; margin-top: 15px;">
            <a href="checkout.php" class="btn">Checkout</a>
        </div>
    </form>
<?php endif; ?>

</body>
</html>
