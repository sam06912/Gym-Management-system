<?php
include 'config.php';
$sql = 'Select * from packages;';
$result = mysqli_query($conn, $sql);
$staff = mysqli_fetch_all($result, MYSQLI_ASSOC);

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - Gym Management System</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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

        .sidebar ul li a.active {
            background-color: #4CAF50;
            color: white;
        }
        .delete-btn {
        background-color: #dc3545; /* Red color */
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
}

.delete-btn:hover {
    background-color: #c82333;
}

    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Gym Dashboard</h2>
        <ul>
            <li><a href="adminpanel.php" class="<?php echo ($current_page == 'adminpanel.php') ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="member.php" class="<?php echo ($current_page == 'member.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Member</a></li>
            <li><a href="admin-package.php" class="<?php echo ($current_page == 'admin-package.php') ? 'active' : ''; ?>"><i class="fas fa-dumbbell"></i> Packages</a></li>
            
            <li><a href="staff.php" class="<?php echo ($current_page == 'staff.php') ? 'active' : ''; ?>"><i class="fas fa-user-tie"></i> Staff</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Package Management</h1>
            <div class="admin-welcome">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, Administrator</span>
            </div>
        </div>
        <!-- Add Member Button -->
        <div class="add-staff-btn">
            <button onclick="openAddStaffModal()"><i class="fas fa-plus"></i> Add Package</button>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Discount Price</th>
                        <!--<th>Max-member</th>-->
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($staff as $employee) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($employee['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['description']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['duration']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['price']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['discount_price']) . "</td>";
                       // echo "<td>" . htmlspecialchars($employee['max_members']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['status']) . "</td>";
                        echo "<td><button class='delete-btn' onclick='editEmployee(" . $employee['id'] . ")'><i class='fas fa-trash'></i> Delete</button></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div id="addStaffModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeAddStaffModal()">&times;</span>
                <h2>Add New Package</h2>
                <form action="include/emp.php" method="POST">
                    <input type="text" name="action" value="addpackage" hidden>
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="description">Description:</label>
                    <input type="text" id="description" name="description" required>

                    <label for="duration">Duration:</label>
                    <input type="text" id="duration" name="duration" required>

                    <label for="price">Price:</label>
                    <input type="text" id="price" name="price" required>

                    <label for="discount_price">Discount Price:</label>
                    <input type="text" id="discount_price" name="discount_price" required>

                   <!-- <label for="max_members">Max Members:</label>
                    <input type="text" id="max_members" name="max_members" required>-->

                    <button type="submit">Add Package</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Add Member Modal -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function openAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'block';
        }

        // Close Add Member Modal
        function closeAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'none';
        }

        function editEmployee(id) {
            if (confirm('Are you sure you want to delete this package?')) {
                var filter = "id=" + id;
                $.ajax({
                    url: "include/delete.php", // Ensure this file handles deletion logic
                    type: "POST",
                    data: {
                        table: 'packages',
                        filter: filter
                    },
                    success: function(response) {
                        alert("Package Deleted Successfully!");
                        location.reload(); // Refresh the page after deletion
                    },
                    error: function(xhr, status, error) {
                        console.error("Error deleting package:", status, error);
                    }
                });

            }
        }
    </script>
</body>

</html>