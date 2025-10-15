<?php
session_start();

if (isset($_GET['deleted'])) {
    echo '<div style="background-color:#d4edda; color:#155724; padding:10px; margin:20px auto; max-width:900px; border-radius:6px; text-align:center;">✅ Order deleted successfully.</div>';
}


$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Getting all the orders from the database, showing the newest orders first
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Orders</title>
    <link rel="icon" href="images/logoimages/logo.png">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('images/background/back12.jpg');
            background-size: cover;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.92);
            max-width: 1100px;
            margin: 60px auto;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #5e3c1f;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #fff2e6;
            color: #5e3c1f;
        }

        tr:nth-child(even) {
            background-color: #fffaf7;
        }

        tr:hover {
            background-color: #fbe1d6;
        }

        a {
            color: #d86f45;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #b95530;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="class container">
        <h2>All Orders</h2>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['order_id']; ?></td> <!-- Order ID -->
                        <td><?= htmlspecialchars($row['fullname']); ?></td> <!-- User (full name) -->
                        <td>Rs <?= number_format($row['total_price'], 2); ?></td> <!-- Total Price -->
                        
                        <td> <!-- Status column -->
                            <span class="status-text"><?= ucfirst($row['status']) ?></span><br>
                            <button class="toggle-status" data-id="<?= $row['order_id']; ?>">Toggle</button>
                        </td>
                        
                        <td><?= $row['order_date']; ?></td> <!-- Date -->
                        
                        <td> <!-- Actions -->
                            <a href="admin_order_view.php?id=<?= $row['order_id']; ?>">View</a> |
                            <a href="admin_order_delete.php?id=<?= $row['order_id']; ?>" onclick="return confirm('Delete this order?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script>
$(document).ready(function() {
    $('.toggle-status').click(function() {
        const button = $(this);
        const orderId = button.data('id');

        $.ajax({
            url: 'toggle_order_status.php',
            method: 'POST',
            data: { id: orderId },
            success: function(response) {
                if (response === 'success') {
                    const statusText = button.closest('td').find('.status-text');
                    const currentStatus = statusText.text().toLowerCase();
                    statusText.text(currentStatus === 'pending' ? 'Completed' : 'Pending');
                } else {
                    alert('Failed to toggle status.');
                }
            }
        });
    });
});
</script>

</body>
</html>
