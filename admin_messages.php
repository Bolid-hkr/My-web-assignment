<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");



// Get all messages along with the sender's username and email, sorted by newest messages first
$sql = "SELECT m.message_id, m.subject, m.message, m.sent_at, u.username, u.email 
        FROM messages m 
        JOIN users u ON m.user_id = u.userid 
        ORDER BY m.sent_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Messages</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9f9;
            background-image:url('images/background/backdash.jpg');
            padding: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #5e3c1f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #fff4ec;
            color: #5e3c1f;
        }

        tr:nth-child(even) {
            background-color: #fef7f2;
        }

        tr:hover {
            background-color: #fdeee5;
        }
    </style>
    <link rel="icon" href="images/logoimages/logo.png">

</head>
<body>
    <div class="container">
        <h2>User Messages</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
            <?php while ($msg = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $msg['message_id'] ?></td>
                <td><?= htmlspecialchars($msg['username']) ?></td>
                <td><?= htmlspecialchars($msg['email']) ?></td>
                <td><?= htmlspecialchars($msg['subject']) ?></td>
                <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                <td><?= $msg['sent_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
