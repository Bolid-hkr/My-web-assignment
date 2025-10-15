<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: code1.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $total = 0;

    // Insert into orders table to generate order_id
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    $insert_order = "INSERT INTO orders (user_id, fullname, phone, address, total_price) 
                     VALUES ('$user_id', '$fullname', '$phone', '$address', '$total')";
    mysqli_query($conn, $insert_order);

    // Get the generated order_id
    $order_id = mysqli_insert_id($conn);


    foreach ($_SESSION['cart'] as $item) {
        $cake_id = $item['id'];
        $cake_name = trim($item['name']);
        $quantity = $item['quantity'];
        $price = $item['price'];

        // 🔍 Check if the cake is available
        $check_query = "SELECT available FROM cakes WHERE cake_id = '$cake_id' LIMIT 1";
        $check_result = mysqli_query($conn, $check_query);

        if (!$check_result) {
            die("Query failed: " . mysqli_error($conn));
        }
        
        $cake_data = mysqli_fetch_assoc($check_result);

        //  If not found or not available, skip this item
        if (!$cake_data || $cake_data['available'] !== 'yes') {
            continue;
        }

        //  Only insert available cakes into the order_items table
        $sql_item = "INSERT INTO order_items (order_id, cake_id, cake_name, quantity, price)
                    VALUES ('$order_id', '$cake_id', '$cake_name', '$quantity', '$price')";
        mysqli_query($conn, $sql_item);


    }

    //  Clearing the cart
    unset($_SESSION['cart']);
    $_SESSION['cart_count'] = 0;

    echo "<h2 style='text-align:center; margin-top:50px;'>Order placed successfully! 🎉</h2>";
    echo "<p style='text-align:center;'><a href='code1.php'>Return to Homepage</a></p>";
} else {
    echo "Error inserting order: " . mysqli_error($conn);
}
?>
