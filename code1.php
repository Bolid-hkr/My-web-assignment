<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mille Little Bakery</title>
    <link rel="icon" href="images/logoimages/logo.png">

    <!-- External CSS and Fonts -->
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        html, body {
        scroll-behavior: smooth;
        }
    </style>

</head>

<body>
    <!-- Header Section -->
    <header class="header">
        <input type="checkbox" name="sidebars" id="option">
        <label for="option" class="fas fa-bars" aria-label="Toggle navigation"></label>

        <a href="#home" class="logo">
            <img src="images/logoimages/logo.png" height="50" width="50" alt="Bakery Logo">
        </a>
        <h1 class="logoname">Mille's Little Bakery</h1>

        <button class="menu-toggle" aria-label="Toggle navigation menu">
            <span class="hamburger"></span>
            <span class="hamburger"></span>
            <span class="hamburger"></span>
        </button>

        <nav class="content">
            <a href="#home">Home</a>
            <a href="#aboutus">About Us</a>
            <a href="#products">Products</a>
            <a href="#contact">Contact Us</a>
        </nav>


        <div class="cart-container">
            <a href="cart.php" class="cart-link">
                <i class="fas fa-shopping-cart"></i>
                <span id="cart-count">
                    <?php 
                        echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; 
                    ?>
                </span>
            </a>
        </div>


        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color: black; margin-right: 10px;">Hi <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="logout.php" class="btn" id="logout">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn" id="login">Login</a>
            <?php endif; ?>
        </div>


    </header>

    <!-- Main Content -->
    <main>

        <!-- Home Section -->
        <section class="home" id="home">
            <div class="homecontent">
                <h3>Freshly Baked Cakes</h3>
                <span>Love at first bite</span>
                <p>Want a cake that looks as good as it tastes? Feel free to shop now!</p>
                <a href="#products" class="btn">Shop now</a>
                </div>
        </section>

        <!-- About Us Section -->
        <section class="aboutus" id="aboutus">
            <h1 class="heading"><span>About</span> Us</h1>
            <div class="row">
                <div class="video">
                    <video src="video/millevideo.mp4" autoplay muted></video>
                </div>
                <div class="content">
                    <h3>Why choose Us?</h3>
                    <p>At Mille Little Bakery, we craft exquisite custom cakes that transform ordinary celebrations into unforgettable experiences.
                        With a flair for creativity and a passion for baking, we combine vibrant flavors and artistic designs, ensuring
                        each cake tells a unique story. From whimsical birthday cakes to elegant wedding creations, our artistic touch and
                        attention to detail set us apart. Every bite is a testament to our dedication, making Mille Little Bakery a beloved
                        spot for those seeking a sweet treat that’s as special as the occasion it celebrates.
                    </p>
                </div>
            </div>
        </section>

        <?php
        $conn = mysqli_connect("localhost", "root", "", "mille_little_bakery");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Getting all cakes that are available
        $cakes_result = mysqli_query($conn, "SELECT * FROM cakes WHERE available = 'yes'");
        ?>

        
        
<section class="products" id="products">
    <h1 class="heading">Our Products</h1>
    <div class="boxvalue">

                <?php
                // Looping through each cakes from the database
                while ($row = mysqli_fetch_assoc($cakes_result)) {
                ?>
                    <div class="box">
                        <div class="image">
                            <!-- Show the image of the cake in the table -->
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        </div>
                        <div class="cakecontent">

                            <!-- Show the cake's name -->
                            <h2><?php echo htmlspecialchars($row['name']); ?></h2>

                            <!-- Show the cake's price -->
                            <div class="price">Rs <?php echo htmlspecialchars($row['price']); ?>/-</div>

                            <!-- "Add to Cart" button with cake info in data attributes -->
                            <a href="#" class="cart-btn add-to-cart" data-id="<?php echo $row['cake_id']; ?>"
                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                            data-price="<?php echo $row['price']; ?>">
                                Add to Cart
                            </a>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </section>




        <!--The Contact Section -->
        <section class="contact" id="contact">
            <h1 class="heading">Contact Us</h1>
            <p>For any queries, feedback, or issues, contact us here and we will definitely get back to you.</p>
            <a href="contactus.php" class="btncontact" target="_self">Contact Us Here</a>
        </section>

    </main>

    <hr>

    <!-- Footer Section -->
    <section class="footer">
        <div class="boxvalue">
            <div class="box">
                <h3>Quick Links</h3>
                <a href="#home">Home</a>
                <a href="#aboutus">About Us</a>
                <a href="#products">Products</a>
                <a href="#contact">Contact Us</a>
            </div>
            <div class="box">
                <h3>Social Media</h3>
                <a href="https://www.facebook.com/share/65QTBBWP7zoWEuQV/?mibextid=qi2Omg" target="_blank">Facebook</a>
                <a href="https://www.instagram.com/mille_little_bakery?igsh=MXJlMDAzcWVkYWFkOA==" target="_blank">Instagram</a>
            </div>
            <div class="box">
                <h3>Contact Info</h3>
                <a href="#contact">Contact Us</a>
            </div>
        </div>
        <div class="credit">&copy; Created By <span>Waleed Rahimun and Gungaram Taanvee</span> | All Rights Reserved</div>
    </section>

    <script>
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault(); //  Prevent default link navigation

                const cakeId = this.getAttribute('data-id');
                const cakeName = this.getAttribute('data-name');
                const cakePrice = this.getAttribute('data-price');

                fetch(`add_to_cart.php?id=${cakeId}&name=${encodeURIComponent(cakeName)}&price=${cakePrice}`)
                    .then(response => response.text())
                    .then(data => {
                        console.log('Cake added to cart');

                        // Update cart count
                        fetch('cart_count.php')
                            .then(res => res.text())
                            .then(count => {
                                document.getElementById('cart-count').innerText = count;
                            });
                    });
            });
        });
    </script>

</body>
</html>
