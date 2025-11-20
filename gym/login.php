<?php
session_start();
$error = '';
$success = '';

// Database connection
include 'config.php';
// Handle Login
if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check for admin credentials
    if (($email === 'admin12' && $password === 'Test45609')  || ($email === 'manager12' && $password === 'Blackspace678')){
        $_SESSION['user_id'] = ($email === 'admin12') ? 'admin' : 'manager';
        $_SESSION['full_name'] =($email === 'admin12') ?  'Administrator' : 'Manager';
        header("Location: adminpanel.php");
        exit();
    }

    // Regular user login
    $sql = "SELECT id, full_name, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $age = (int)$_POST['age'];

    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (full_name, email, password, phone, address, gender, age) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $full_name, $email, $password, $phone, $address, $gender, $age);
        
        if ($stmt->execute()) {
            $success = "Registration successful! Please login.";
        } else {
            $error = "Registration failed! Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM MS - Login & Register</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .auth-container {
            max-width: 400px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .auth-btn {
            width: 100%;
            padding: 1rem;
            background: #ff9f7a;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 1rem;
            transition: background 0.3s ease;
        }

        .auth-btn:hover {
            background: #ff8c61;
        }

        .toggle-form {
            text-align: center;
            margin-top: 1rem;
            color: #666;
        }

        .toggle-form span {
            color: #ff9f7a;
            cursor: pointer;
            transition: 0.3 ease;
        }

        .error-message {
            background: #ffe6e6;
            color: #d63031;
            padding: 0.8rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .success-message {
            background: #e6ffe6;
            color: #27ae60;
            padding: 0.8rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
    </style>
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
    </header>

    <div class="auth-container">
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="loginForm" action="" method="POST" style="display: block;">
            <h2>Login</h2>
            <div class="form-group">
                <label for="login-email">Username/Email</label>
                <input type="text" id="login-email" name="email" required>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
              <div style="position: relative;">
        <input type="password" id="login-password" name="password" required style="padding-right: 40px;">
        <img src="picture/hidden.png" alt="Toggle Password" id="toggle-login-password"
             style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); width: 20px; cursor: pointer;">
    </div>
            </div>
            <button type="submit" name="login" class="auth-btn">Login</button>
            <div class="toggle-form">
                Don't have an account? <span onclick="toggleForm()">Register</span>
            </div>
        </form>

        <!-- Registration Form -->
        <form id="registerForm" action="" method="POST" style="display: none;">
            <h2>Register</h2>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"pattern="^(?!.*@)[A-Za-zÀ-ÖØ-öø-ÿ'’\-\. ]{2,50}$" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                 <div style="position: relative;">
        <input type="password" id="password" name="password" required style="padding-right: 40px;">
        <img src="picture/hidden.png" alt="Toggle Password" id="toggle-register-password"
             style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); width: 20px; cursor: pointer;">
    </div>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" required min="1" max="100">
            </div>
            <button type="submit" name="register" class="auth-btn">Register</button>
            <div class="toggle-form">
                Already have an account? <span onclick="toggleForm()">Login</span>
            </div>
        </form>
    </div>

    <script>
        
    function togglePassword(inputId, toggleId) {
        const input = document.getElementById(inputId);
        const toggle = document.getElementById(toggleId);
        let isVisible = false;

        toggle.addEventListener('click', function () {
            isVisible = !isVisible;
            input.type = isVisible ? 'text' : 'password';
            toggle.src = isVisible ? 'picture/eye.png' : 'picture/hidden.png';
        });
    }

    togglePassword('login-password', 'toggle-login-password');
    togglePassword('password', 'toggle-register-password');
</script>
<script>
    // Toggle password visibility function (already present)
    function togglePassword(inputId, toggleId) {
        const input = document.getElementById(inputId);
        const toggle = document.getElementById(toggleId);
        let isVisible = false;

        toggle.addEventListener('click', function () {
            isVisible = !isVisible;
            input.type = isVisible ? 'text' : 'password';
            toggle.src = isVisible ? 'picture/eye.png' : 'picture/hidden.png';
        });
    }

    togglePassword('login-password', 'toggle-login-password');
    togglePassword('password', 'toggle-register-password');

    // 🔧 Add this to make Register/Login form toggle work
    function toggleForm() {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        if (loginForm.style.display === 'none') {
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
        } else {
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
        }
    }
</script>


</body>
</html>
