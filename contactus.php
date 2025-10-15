<?php
session_start();
$success_banner = '';
if (isset($_SESSION['message_sent'])) {
    $success_banner = '<div class="success-banner">🎉 Your message has been sent successfully!</div>';
    unset($_SESSION['message_sent']);
}

$conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('You must be logged in to send a message.'); window.location.href='login.php';</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $insert = "INSERT INTO messages (user_id, subject, message) VALUES ('$user_id', '$subject', '$message')";
    if (mysqli_query($conn, $insert)) {
        $_SESSION['message_sent'] = true;
        header("Location: contactus.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="contactus.css">
    <link rel="icon" href="images/logoimages/logo.png">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('images/background/back69.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }

        .contact-section {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 50px 20px;
            border-radius: 16px;
            max-width: 700px;
            margin: 50px auto;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .contact-section h1 {
            text-align: center;
            font-size: 32px;
            color: #5e3c1f;
            margin-bottom: 20px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #fffaf7;
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contact-form button {
            background-color: #d86f45;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .contact-form button:hover {
            background-color: #b95530;
        }
        .success-banner {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin: 20px auto;
            width: 90%;
            max-width: 600px;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php echo $success_banner; ?>

    <section class="contact-section" id="contact">
        <h1>Contact Us</h1>
        <form method="post" class="contact-form" onsubmit="return validateForm()">
            <input type="text" id="subject" name="subject" placeholder="Subject" required>
            <textarea id="message" name="message" placeholder="Your message..." required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>

    <script>
        function validateForm() {
            const subject = document.getElementById("subject").value.trim();
            const message = document.getElementById("message").value.trim();

            if (subject.length < 3) {
                alert("Please enter a valid subject (min 3 characters).");
                return false;
            }

            if (message.length < 10) {
                alert("Please enter a meaningful message (min 10 characters).");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
