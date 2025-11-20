<!DOCTYPE html>
<?php
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym12db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $submission_date = date('Y-m-d H:i:s');

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, submission_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $phone, $subject, $message, $submission_date);

    // Execute the statement
    if ($stmt->execute()) {
        $success_message = "Thank you for your message. We will get back to you soon!";
    } else {
        $error_message = "Sorry, there was an error sending your message. Please try again.";
    }

    $stmt->close();
}
$conn->close();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM MS - Contact Us</title>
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
        <div class="user-login">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span style="color: #fff; margin-right: 15px;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" style="color: #ff7f50;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php">Login/Signup</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-container">
            <div class="contact-info">
                <h2>Contact Us</h2>
                <p class="contact-intro">We'd love to hear from you! Get in touch with us for any inquiries about memberships, training programs, or general questions.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="contact-icon">📍</i>
                        <div class="contact-text">
                            <h3>Visit Us</h3>
                            <p>New Road, Kathmandu</p>
                            <p>Nepal</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="contact-icon">📧</i>
                        <div class="contact-text">
                            <h3>Email Us</h3>
                            <p><a href="mailto:Metrogym123@gmail.com">Metrogym123@gmail.com</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="contact-icon">📞</i>
                        <div class="contact-text">
                            <h3>Call Us</h3>
                            <p><a href="tel:9856723456">9856723456,9842547812</a></p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="contact-icon">⏰</i>
                        <div class="contact-text">
                            <h3>Opening Hours</h3>
                            <p>Monday - Friday: 6:00 AM - 10:00 PM</p>
                            <p>Saturday - Sunday: 7:00 AM - 8:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send us a Message</h2>
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <form id="contactForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <input type="text" id="name" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" id="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" id="phone" name="phone" placeholder="Your Phone Number">
                    </div>
                    <div class="form-group">
                        <select id="subject" name="subject" required>
                            <option value="">Select Subject</option>
                            <option value="membership">Membership Inquiry</option>
                            <option value="training">Personal Training</option>
                            <option value="feedback">Feedback</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea id="message" name="message" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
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
