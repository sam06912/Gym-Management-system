<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    session_start();
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM MS - About Us</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="logo">
        <img src="picture/logo1.webp" alt="Gym Logo" class="logo-img">
            <span>GYM MS</span>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="about.php">ABOUT US</a></li>
                <li><a href="contact.php">CONTACT US</a></li>
                <li><a href="packages.php">PACKAGES</a></li>
            </ul>
        </nav>
        <!-- User Login/Profile Section -->
        <div class="user-login">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span style="color: #fff; margin-right: 15px;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" style="color: #ff7f50;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php">Login/Signup</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- About Us Section -->
    <section class="about-section">
        <!-- Image Container -->
        <div class="about-images">
            <img src="picture/aboutgym.jpg" alt="Gym Interior">
            <img src="picture/aboutgym2.jpg" alt="Gym Training">
        </div>

        <!-- About Us Content -->
        <div class="about-content">
            <h2>About Us</h2>
            <p>
                Welcome to MetroGym MS, where fitness meets passion! Our gym is equipped with state-of-the-art machines 
                and a wide range of weights to cater to all fitness levels.  
            </p>
            <p>
                Our certified trainers are here to guide you, ensuring you achieve your fitness goals with personalized 
                workout plans and expert advice. Whether you're a beginner or an experienced athlete, we have 
                the right equipment and support to push you to your limits!<br>
                With the right plan and well experienced tainer we have achieved a lot.<br>
                Our gym is a place where you can come and feel at home, relax and enjoy your workout.
            </p>
        </div>
    </section>
      <!-- Footer Section -->
      <footer class="site-footer">
        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-logo">
                <img src="picture/backgroundaboutcopy.jpg" alt="Gym Logo" class="footer-img">
            </div>

            <!-- Navigation Section -->
            <div class="footer-section">
                <h3>NAVIGATION</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="#">Book a free trial</a></li>
                    <li><a href="#">Prices And Packages</a></li>
                </ul>
            </div>

            <!-- Branch Section -->
            <div class="footer-section">
                <h3>LOCATION AT</h3>
                <ul>
                    <li><i class="location-icon">📍</i> New Road, Kathmandu</li>
                </ul>
            </div>

            <!-- Opening Time Section -->
            <div class="footer-section">
                <h3>OPENING TIME</h3>
                <ul>
                    <li><i class="time-icon">⏰</i> Sun-Fri: 6AM - 8PM</li>
                    <li><i class="time-icon">⏰</i> Sat: Closed</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Copyright 2025 by GYM MS. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
