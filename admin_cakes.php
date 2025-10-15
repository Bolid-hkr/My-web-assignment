<?php
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handling the deletion of a cake
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM cakes WHERE cake_id = $delete_id");
    header("Location: admin_cakes.php");
    exit();
}

// Toggle availability for the cakes
if (isset($_GET['toggle'])) {
    $toggle_id = $_GET['toggle'];
    $result = mysqli_query($conn, "SELECT available FROM cakes WHERE cake_id = $toggle_id");
    $cake = mysqli_fetch_assoc($result);
    $new_status = $cake['available'] === 'yes' ? 'no' : 'yes';
    mysqli_query($conn, "UPDATE cakes SET available = '$new_status' WHERE cake_id = $toggle_id");
    header("Location: admin_cakes.php");
    exit();
}

// Fetch all cakes
$cakes = mysqli_query($conn, "SELECT * FROM cakes ORDER BY cake_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Cakes</title>
    <link rel="icon" href="images/logoimages/logo.png">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('images/background/back69.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }

        .container {
            background-color: rgba(224, 135, 87, 0.95);
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #5e3c1f;
            font-size: 30px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        th {
            background-color: #fff2e6;
            color: #5e3c1f;
            font-size: 16px;
            padding: 12px;
        }

        td {
            background-color: #fff;
            padding: 12px;
            font-size: 15px;
        }

        tr:nth-child(even) td {
            background-color: #fef7f2;
        }

        tr:hover td {
            background-color: #f9e4d4;
        }

        a.button {
            display: inline-block;
            background-color: #d86f45;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        a.button:hover {
            background-color: #ba5533;
        }
    </style>

</head>
<body>
    <div class="container">
        <h2>Manage Cakes</h2>
        <p><a href="admin_add_cake.php">➕ Add New Cake</a></p>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
            <?php while ($cake = mysqli_fetch_assoc($cakes)) { ?>
                <tr>
                    <td><?= $cake['cake_id']; ?></td>
                    <td><?= htmlspecialchars($cake['name']); ?></td>
                    <td>Rs <?= number_format($cake['price'], 2); ?></td>
                    <td><?= $cake['available']; ?> 
                        (<a href="?toggle=<?= $cake['cake_id']; ?>">Toggle</a>)
                    </td>
                    <td>
                        <a href="admin_edit_cake.php?id=<?= $cake['cake_id']; ?>">Edit</a> | 
                        <a href="?delete=<?= $cake['cake_id']; ?>" onclick="return confirm('Delete this cake?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
