<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM MS - Home</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <!-- Logo or Text on the Left -->
        <div class="logo">
        <img src="picture/logo1.webp" alt="Gym Logo" class="logo-img">
            <span>GYM MS</span>
        </div>

        <!-- Navigation Links Centered -->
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

    <!-- Main Content with Background Image -->
    <main>
        <div class="main-content">
            <h1>Your Fitness Journey Starts Here</h1>
        </div>
    </main>

    <!-- Equipment and Trainer Section -->
    <section class="equipment-trainer">
        <h2>Equipment and Trainer</h2>
        <p>
            The gym provides you with highly efficient equipment in top-notch condition, which will increase your performance to the next level.<br> Also, trainers are provided to the members who support them through the journey of fitness and help them achieve perfection.<br>With offering yoga class for the women on different occasion.
        </p>
        <div class="image-grid">
            <div class="image-row">
                <img src="picture/imp1.jpg" alt="Equipment 1">
                <img src="picture/workout.webp" alt="New Image">
                <img src="picture/imp2.jpg" alt="Equipment 2">
            </div>
            <div class="image-row">
                <img src="picture/imp3.jpg" alt="Trainer 1">
                <img src="picture/yoga.avif" alt="Trainer 2">
            </div>
        </div>
    </section>
    <!-- Pricing Section -->
    <section class="pricing">
        <h2>Pricing</h2>

        <!-- Regular Membership -->
        <div class="pricing-table">
            <h3>Regular Membership</h3>
            <table>
                <tr>
                    <th></th>
                    <th>1 month</th>
                    <th>3 months</th>
                    <th>6 months</th>
                    <th>1 year</th>
                </tr>
                <tr>
                    <td>Gym</td>
                    <td>Nrs. 3,390</td>
                    <td>Nrs. 9,040</td>
                    <td>Nrs. 16,385</td>
                    <td>Nrs. 28,250</td>
                </tr>
                <tr>
                    <td>Gym and Cardio</td>
                    <td>Nrs. 4,520</td>
                    <td>Nrs. 11,300</td>
                    <td>Nrs. 20,905</td>
                    <td>Nrs. 36,160</td>
                </tr>
            </table>
        </div>

        <p class="pricing-note">
            🏋️‍♂️ All of the above prices include trainers, a fully customized workout plan, a nutrition plan, and shower facilities.
        </p>

        <!-- Day Time Membership -->
        <div class="pricing-table">
            <h3>Day Time Membership</h3>
            <table>
                <tr>
                    <th></th>
                    <th>1 month</th>
                    <th>3 months</th>
                    <th>6 months</th>
                    <th>1 year</th>
                </tr>
                <tr>
                    <td>Gym</td>
                    <td>Nrs. 2,500</td>
                    <td>Nrs. 7,000</td>
                    <td>Nrs. 12,000</td>
                    <td>Nrs. 20,000</td>
                </tr>
                <tr>
                    <td>Gym and Cardio</td>
                    <td>Nrs. 3,500</td>
                    <td>Nrs. 8,500</td>
                    <td>Nrs. 15,000</td>
                    <td>Nrs. 25,000</td>
                </tr>
            </table>
        </div>

        <p class="timing-note">⏰ Timing - 10 AM to 4 PM</p>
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
