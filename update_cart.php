<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $index => $qty) {
        $qty = intval($qty);
        if ($qty > 0) {
            $_SESSION['cart'][$index]['quantity'] = $qty;
        }
    }
    $_SESSION['message'] = "Cart updated successfully!";

}

// Redirect back to cart
header("Location: cart.php");
exit();
?>
