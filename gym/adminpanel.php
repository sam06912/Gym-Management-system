<?php
session_start();
include 'config.php';
function countdata($conn,$table) {
    $sql = "SELECT COUNT(*) AS total FROM $table";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    } else {
        error_log("Count query failed: " . mysqli_error($conn));
        return 0;
    }
}
$package = countdata($conn,'packages');
$staff = countdata($conn,'staff');
$member = countdata($conn,'membership');
$user = countdata($conn,'users');


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Management Dashboard</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <style>
        .sidebar ul li a.active {
            background-color: #4CAF50;
            color: white;
        }
    </style>
        <div class="sidebar">
            <h2>Gym Dashboard</h2>
            <ul>
                <li><a href="adminpanel.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="member.php"><i class="fas fa-users"></i> Members</a></li>
                <li><a href="admin-package.php"><i class="fas fa-dumbbell"></i> Packages</a></li>
                <li><a href="staff.php"><i class="fas fa-user-tie"></i> Staff</a></li>
                <li><a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

    <div class="main-content">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <div class="admin-welcome">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, Administrator</span>
            </div>
        </div>

        <div class="stats-container">
            <div class="stats-card bg-purple">
                <i class="fas fa-calendar-check"></i>
                <div class="stats-info">
                    <h3>Member</h3>
                    <p><?php echo $member ?></p>
                  
                </div>
            </div>

            <div class="stats-card bg-blue">
                <i class="fas fa-user-plus"></i>
                <div class="stats-info">
                    <h3>Total Members</h3>
                    <p><?php echo $user ?></p>
                    
                </div>
            </div>

            <div class="stats-card bg-green">
                <i class="fas fa-users"></i>
                <div class="stats-info">
                    <h3>Total working staff</h3>
                    <p><?php echo $staff ?></p>
                    
                </div>
            </div>

            <!-- <div class="stats-card bg-orange">
                <i class="fas fa-wallet"></i>
                <div class="stats-info">
                    <h3>Partial Payments</h3>
                    <p>2</p>
                    <span>Pending Payments</span>
                </div>
            </div> -->

            <!-- <div class="stats-card bg-red">
                <i class="fas fa-coins"></i>
                <div class="stats-info">
                    <h3>Total Payments</h3>
                    <p>Rs.30,450</p>
                    <span>This Month</span>
                </div>
            </div> -->

            <div class="stats-card bg-teal">
                <i class="fas fa-dumbbell"></i>
                <div class="stats-info">
                    <h3>Available Packages</h3>
                    <p><?php echo $package ?></p>
                    
                </div>
            </div>
        </div>
    </div>
</body>
</html>