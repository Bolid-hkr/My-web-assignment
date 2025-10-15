<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="images/logoimages/logo.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .error-message {
            color: #ff3333;
            background: #ffeeee;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ffcccc;
        }
        .error-message p {
            margin: 5px 0;
        }
        .debug-info {
            background: #f0f0f0; 
            padding: 20px; 
            margin: 20px; 
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
<?php
session_start();


// Conneting to the database
$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if (!$conn) {
    die("<h3 style='color:red'>Database connection failed: " . mysqli_connect_error() . "</h3>");
}

$errors = [];

// Processing the form which have been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, isset($_POST['email']) ? $_POST['email'] : '');
    $username = mysqli_real_escape_string($conn, isset($_POST['name']) ? $_POST['name'] : '');
    $password = mysqli_real_escape_string($conn, isset($_POST['password']) ? $_POST['password'] : '');
    $confirm_password = mysqli_real_escape_string($conn, isset($_POST['confirm-password']) ? $_POST['confirm-password'] : '');
    
    // Validating the inputs
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($username)) {
        $errors[] = "Username is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Checking if the email entered exists in the database
    $check_query = "SELECT email FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        $errors[] = "Email already registered";
    }
    
    // If no errors, proceed with registration and add the credentials to the table users
    if (empty($errors)) {
        $sql = "INSERT INTO users (username, email, password, role) 
                VALUES ('$username', '$email', '$password', 'user')";
        
        if (mysqli_query($conn, $sql)) {
            $new_user_id = mysqli_insert_id($conn); // new user id
            // session to log the user in
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';
        
            header("Location: code1.php");
            exit();
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
    }
}
?>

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
                <a href="https://www.facebook.com/people/Mille-Little-Bakery/61557540756500/?mibextid=kFxxJD"><i class='bx bxl-facebook-square'></i></a>
                <a href="https://www.tiktok.com/@millelittlebakery"><i class='bx bxl-tiktok'></i></a>
            </div>
        </div>
    </div>

    <div class="logreg-box">
        <div class="form-box login">
            <?php 
            if (isset($_SESSION['errors'])) {
                echo '<div class="error-message">';
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p>$error</p>";
                }
                echo '</div>';
                unset($_SESSION['errors']);
            }
            ?>

            <form method="POST" action="">
                <h2>Register yourself</h2>
                <div class="input-box">
                    <span class="icon"><i class='bx bxs-envelope'></i></span>
                    <input type="email" name="email" id="email" 
                           value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>">
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon"><i class='bx bxs-lock'></i></span>
                    <input type="password" name="password" id="password" required>
                    <label>Password</label>
                </div>
                <div class="input-box">
                    <span class="icon"><i class='bx bxs-lock'></i></span>
                    <input type="password" name="confirm-password" id="confirm-password" required>
                    <label>Confirm Password</label>
                </div>
                <div class="input-box">
                    <input type="text" name="name" id="name" required 
                           value="<?php echo isset($_SESSION['form_data']['name']) ? htmlspecialchars($_SESSION['form_data']['name']) : ''; ?>">
                    <label>Username</label>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>
        </div>
    </div>
</div>

<?php 
// Clearing the form from the current session
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}
?>
</body>
</html>