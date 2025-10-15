

<?php
session_start();

if (isset($_GET['id']) && isset($_GET['name']) && isset($_GET['price'])) {
    $id = $_GET['id'];
    $name = $_GET['name'];
    $price = $_GET['price'];

    // Creating new cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Use the user ID as key for quantity update
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
    }

    echo "success"; 
} else {
    echo "invalid data";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
    <link rel="icon" href="images/logoimages/logo.png">

</head>
<body>
    <p><?php echo $response; ?></p> 
</body>
</html>