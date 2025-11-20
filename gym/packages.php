<?php
include "config.php";
session_start();
$sql = "SELECT * FROM packages";
$result = mysqli_query($conn, $sql);
$packages = mysqli_fetch_all($result, MYSQLI_ASSOC);
// print_r($packages);
$packages = json_decode(json_encode($packages));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM MS - Packages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            overflow-y: auto;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            position: relative;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 32px;
            font-weight: 800;
            font-family: 'Montserrat', 'Segoe UI', sans-serif;
            color: #fff;
            margin-right: auto;
            letter-spacing: 1px;
        }

        .logo-img {
            width: 60px;
            height: auto;
            margin-right: 12px;
            filter: invert(1);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        form input,
        form select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .add-staff-btn {
            margin: 20px 0;
        }

        .add-staff-btn button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .add-staff-btn button:hover {
            background-color: #45a049;
        }

        nav {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        nav ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 40px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 23px;
            transition: color 0.3s ease;
            padding: 8px 16px;
            border-radius: 5px;
            letter-spacing: 0.5px;
        }

        nav ul li a:hover {
            color: #FFC300;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .user-login {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-login a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 5px;
        }

        .user-login a:hover {
            color: #FFC300;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .user-login span {
            font-size: 18px;
            font-weight: 500;
        }

        .packages-container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }

        .packages-title {
            width: 100%;
            text-align: center;
            color: #333;
            margin-bottom: 2rem;
            font-size: 2.5rem;
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .package-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            width: 100%;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
        }

        .package-header {
            background: linear-gradient(135deg, #ff9f7a, #ff7f50);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }

        .package-header h3 {
            margin: 0;
            font-size: 1.6rem;
            margin-bottom: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .price {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.7rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .duration {
            font-size: 1rem;
            opacity: 0.9;
        }

        .discount-tag {
            position: absolute;
            top: 10px;
            right: -30px;
            background: linear-gradient(135deg, #ff4444, #cc0000);
            color: white;
            padding: 5px 30px;
            transform: rotate(45deg);
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .package-content {
            padding: 2rem;
            background: #fff;
        }

        .package-content ul {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem 0;
        }

        .package-content ul li {
            margin-bottom: 0.8rem;
            padding-left: 1.5rem;
            position: relative;
            color: #333;
            font-size: 1.1rem;
        }

        .package-content ul li:before {
            content: "✓";
            color: #ff9f7a;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        .booking-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 12px 24px;
            background-color: #FFC300;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .booking-btn:hover {
            background-color: #e6b000;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .payment-note {
    position: fixed;
    bottom: 0;
    width: 100%;
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 15px 10px;
    font-size: 16px;
    font-weight: 500;
    box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

.payment-note p {
    margin: 0;
}


        @media (max-width: 768px) {
            .packages-grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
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

        <!-- User Login/Profile Section on the Right -->
        <div class="user-login">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color: #fff; margin-right: 15px;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="logout.php" style="color: #ff7f50;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php">Login/Signup</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="packages-container">
        <h2 class="packages-title">Our Special Packages</h2>

        <div class="packages-grid">
            <?php foreach ($packages as $key => $value) { ?>
                <div class="package-card">
                    <div class="package-header">

                        <input type="hidden" value="<?php echo $value->id ?>" name="package_id">
                        <h3><?php echo $value->name ?></h3>
                        <div class="price"><?php echo $value->price ?></div>
                        <div class="duration"><?php echo $value->duration ?></div>
                    </div>
                    <div class="package-content ">
                        <?php echo $value->description ?>

                    </div>
                    <button class="booking-btn" data-package-id="<?php echo $value->id; ?>">BOOK NOW</button>




                </div>
            <?php } ?>

        </div>

    

    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            const user_id = <?php echo isset($_SESSION['user_id']) ? json_encode($_SESSION['user_id']) : 'null'; ?>;
            const user_name = <?php echo isset($_SESSION['full_name']) ? json_encode($_SESSION['full_name']) : 'null'; ?>;
            const user_email = <?php echo isset($_SESSION['email']) ? json_encode($_SESSION['email']) : 'null'; ?>;
            const user_phone = <?php echo isset($_SESSION['phone']) ? json_encode($_SESSION['phone']) : 'null'; ?>;

            $('.booking-btn').on('click', function() {
                const package_id = $(this).data('package-id');
                // Find the package card and extract info
                const card = $(this).closest('.package-card');
                const package_name = card.find('h3').text();
                const package_price = card.find('.price').text();

                if (user_id === null) {
                    alert("Please log in to book a package.");
                    return;
                }

               

                // Otherwise, redirect to Khalti checkout with pre-filled info
                let priceOverride = null;
                if (package_name.trim().toLowerCase() === '1 month') priceOverride = 5000;
                if (package_name.trim().toLowerCase() === 'special ability care') priceOverride = 10000;
                if (package_name.trim().toLowerCase() === 'senior wellness') priceOverride = 6500;
                if (package_name.trim().toLowerCase() === '1 day tourist') priceOverride = 500;
                let amount = priceOverride !== null ? parseInt(priceOverride) : parseInt(package_price.replace(/[^0-9]/g, ''));
                if (isNaN(amount)) {
                    alert("Invalid package price.");
                    return;
                }
                amount = amount * 100; // always multiply by 100 only once, no decimals
                const params = new URLSearchParams({
                    inputAmount4: amount,
                    inputPurchasedOrderId4: package_id,
                    inputPurchasedOrderName: package_name,
                    inputId: user_id,
                    inputName: user_name || '',
                    inputEmail: user_email || '',
                    inputPhone: user_phone || ''
                });
                window.location.href = `khalti/checkout.php?${params.toString()}`;
            });
        });
    </script>
<!-- Fixed Payment Note -->
<div class="payment-note">
    <p>
        <strong>Note:</strong> Payments are done through cash by visiting the gym. We encourage full payment. 
        Partial payment can be made, but the full amount must be paid within one week.
    </p>
</div>




</body>

</html>