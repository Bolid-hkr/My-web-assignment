<?php
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // inputs directly 
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = (float)$_POST['price']; 
    $image = $_POST['image'];
    
    $available = ($_POST['available'] === 'no') ? 'no' : 'yes';

    // Insert the new cake into the database
    $sql = "INSERT INTO cakes (name, description, price, image, available) 
            VALUES ('$name', '$description', $price, '$image', '$available')";

    // Execute the query to insert it
    if (mysqli_query($conn, $sql)) {
        // If adding the cake is successful, redirect to admin page
        header("Location: admin_cakes.php");
        exit();
    } else {
        echo "Error adding cake: " . mysqli_error($conn);
    }
}
?>

?>


<!DOCTYPE html>
<html>
<head>
    <title>Add New Cake</title>
    <link rel="icon" href="images/logoimages/logo.png">

    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: url('images/background/back12.jpg');
        background-size: cover;
        margin: 0;
        padding: 0;
    }

    .container {
        background-color: rgba(255, 255, 255, 0.95);
        max-width: 500px;
        margin: 50px auto;
        padding: 30px 40px;
        border-radius: 14px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    h2 {
        text-align: center;
        color: #5e3c1f;
        margin-bottom: 30px;
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #444;
    }

    input[type="text"],
    input[type="number"],
    select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #fffaf7;
    }

    button {
        margin-top: 25px;
        width: 100%;
        background-color: #d86f45;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #b95530;
    }
</style>

</head>
<body>
    <div class="class container">
        <h2>Add New Cake</h2>
        <form method="POST">
            <label>Name:</label><br>
            <input type="text" name="name" required><br><br>

            <label>Description:</label><br>
            <textarea name="description" required></textarea><br><br>

            <label>Price:</label><br>
            <input type="number" step="0.01" name="price" required><br><br>

            <label>Image URL:</label><br>
            <input type="text" name="image"><br><br>

            <label>Available?</label><br>
            <select name="available">
                <option value="yes" selected>Yes</option>
                <option value="no">No</option>
            </select><br><br>

            <button type="submit">Add Cake</button>
        </form>
        <p><a href="admin_cakes.php">← Back to Cakes</a></p>
    </div>
</body>
</html>
