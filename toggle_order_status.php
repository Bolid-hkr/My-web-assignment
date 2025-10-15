<?php
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn || !isset($_POST['id'])) {
    echo "error";
    exit();
}

$order_id = (int) $_POST['id'];

$res = mysqli_query($conn, "SELECT status FROM orders WHERE order_id = $order_id");
$order = mysqli_fetch_assoc($res);

if (!$order) {
    echo "error";
    exit();
}

$new_status = $order['status'] === 'pending' ? 'completed' : 'pending';

mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE order_id = $order_id");
echo "success";
?>
