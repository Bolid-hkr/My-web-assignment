<?php
session_start();



$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];

    // Deleting associated order items first 
    $delete_items = "DELETE FROM order_items WHERE order_id = $order_id";
    mysqli_query($conn, $delete_items);

    // Then deleting the order itself
    $delete_order = "DELETE FROM orders WHERE order_id = $order_id";
    if (mysqli_query($conn, $delete_order)) {
        header("Location: admin_orders.php?deleted=1");
        exit();
    } else {
        echo "Error deleting order: " . mysqli_error($conn);
    }
} else {
    echo "No order ID specified.";
}
?>
