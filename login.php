<?php
session_start();

// Connecting to the database
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = "";

// Handling the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if ($user['password'] === $password) {
            $_SESSION['user_id'] = $user['userid'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $_SESSION['cart']=[]; //clearing the cart 
            $_SESSION['cart_count'] = 0; //reseting the counter next to the cart

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php"); // admin_dashboard.php for admin login
            } else {
                header("Location: code1.php"); // user homepage
            }            
        exit();
        } else {
            echo "Wrong password";
        }
    } else {
        echo "User not found";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mille Little Bakery</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="images/logoimages/logo.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<div class="background"></div>
<div class="container">
    <div class="content">
        <h2 class="logo"><img src="images/logoimages/logo.png" width="50px" height="50px">Mille Little Bakery</h2>
        <div class="text-sci">
            <h2>Welcome<br>To My Website.</h2>
            <p>Where your imagination becomes true.</p>
            <span>Where creativity meets reality.</span>
            <div class="social-icons">
                <a href="https://www.instagram.com/mille_little_bakery/"><i class='bx bxl-instagram-alt'></i></a>
                <a href="https://www.facebook.com/people/Mille-Little-Bakery/61557540756500/"><i class='bx bxl-facebook-square'></i></a>
                <a href="https://www.tiktok.com/@millelittlebakery"><i class='bx bxl-tiktok'></i></a>
            </div>
        </div>
    </div>

    <div class="logreg-box">
        <div class="form-box login">
            <form action="login.php" method="POST">
                <h2>Sign In</h2>

                <?php if (isset($error)): ?>
                    <p style="color: red; margin-bottom: 10px;"><?php echo $error; ?></p>
                <?php endif; ?>

                <div class="input-box">
                    <span class="icon"><i class='bx bxs-envelope'></i></span>
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon"><i class='bx bxs-lock'></i></span>
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit" class="btn">Sign In</button>
                <div class="login-register">
                    <p>Don't have an account? <a href="register.php" class="register-link"> Register</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('forgot-password').addEventListener('click', () => {
        alert('Forgot password feature not implemented yet!');
    });
</script>
