<?php
session_start();

if (isset($_GET['index'])) {
    $index = $_GET['index'];

    // Checking if the item exists in the cart
    if (isset($_SESSION['cart'][$index])) {
        // Idecrementing the cart counter
        if ($_SESSION['cart'][$index]['quantity'] > 1) {
            $_SESSION['cart'][$index]['quantity']--;
        } else {
            // removing the item if only 1
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
}

header("Location: cart.php");
exit();
