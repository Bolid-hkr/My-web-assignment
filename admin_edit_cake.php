<?php
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    echo "No cake ID provided.";
    exit();
}

$cake_id = (int)$_GET['id'];

<?php
// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form inputs directly
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = (float)$_POST['price'];
    $image = $_POST['image'];
    $available = ($_POST['available'] === 'no') ? 'no' : 'yes';

    // Updating the cake details in the database
    $sql = "UPDATE cakes 
            SET name='$name', description='$description', price=$price, image='$image', available='$available'
            WHERE cake_id=$cake_id";

    // executing th update query
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_cakes.php"); // Redirect after updating
        exit();
    } else {
        echo "Error updating cake: " . mysqli_error($conn);
    }
}
?>


// Load existing cake data
$result = mysqli_query($conn, "SELECT * FROM cakes WHERE cake_id = $cake_id LIMIT 1");
$cake = mysqli_fetch_assoc($result);

if (!$cake) {
    echo "Cake not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Cake</title>
    <link rel="icon" href="images/logoimages/logo.png">
</head>
<body>
    <h2>Edit Cake</h2>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($cake['name']); ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" required><?= htmlspecialchars($cake['description']); ?></textarea><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" value="<?= $cake['price']; ?>" required><br><br>

        <label>Image URL:</label><br>
        <input type="text" name="image" value="<?= htmlspecialchars($cake['image']); ?>"><br><br>

        <label>Available?</label><br>
        <select name="available">
            <option value="yes" <?= $cake['available'] === 'yes' ? 'selected' : ''; ?>>Yes</option>
            <option value="no" <?= $cake['available'] === 'no' ? 'selected' : ''; ?>>No</option>
        </select><br><br>

        <button type="submit">Update Cake</button>
    </form>
    <p><a href="admin_cakes.php">← Back to Cakes</a></p>
</body>
</html>
