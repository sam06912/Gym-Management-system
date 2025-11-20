<?php
include 'config.php';
$sql = 'Select * from staff;';
$result = mysqli_query($conn, $sql);
$staff = mysqli_fetch_all($result, MYSQLI_ASSOC);

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff - Gym Management System</title>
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
            background-color: rgba(0,0,0,0.4);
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
        form input, form select {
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
            <h1>Staff Management</h1>
            <div class="admin-welcome">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, Administrator</span>
            </div>
        </div>
        <!-- Add Member Button -->
        <div class="add-staff-btn">
            <button onclick="openAddStaffModal()"><i class="fas fa-plus"></i> Add Staff</button>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Address</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                        <th>Salary (Monthly)</th>
                        <th>Working Hours</th>
                        <th>Action</th> <!-- New Action Column -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($staff as $employee) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($employee['fullname']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['address']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['phone']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['role']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['salary']) . "</td>";
                        echo "<td>" . htmlspecialchars($employee['working_hour']) . "</td>";
                        // Add Delete Button
                        
                        echo "<td><button class='delete-btn' onclick='deleteStaff(" . $employee['id'] . ")'><i class='fas fa-trash'></i>Delete</button></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div id="addStaffModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeAddStaffModal()">&times;</span>
                <h2>Add New Staff</h2>
                <form action="include/emp.php" method="POST">
                    <input type="text" name="action" value="addstaff" hidden>
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" required>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required>

                    <label for="role">Role:</label>
                    <select id="role" name="role" onchange="toggleCustomRoleInput()" required>
                        <option value="Manager">Manager</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Trainer">Trainer</option>
                        <option value="Cleaner">Cleaner</option>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" id="customRole" name="customRole" style="display: none;" placeholder="Enter custom role">

                    <label for="salary">Salary:</label>
                    <input type="text" id="salary" name="salary" required>

                    <label for="starting_time">Starting Time:</label>
                    <input type="time" id="starting_time" name="starting_time" required>

                    <label for="ending_time">Ending Time:</label>
                    <input type="time" id="ending_time" name="ending_time" required> 
                    <button type="submit">Add Staff</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function toggleCustomRoleInput() {
            var roleSelect = document.getElementById('role');
            var customRoleInput = document.getElementById('customRole');
            if (roleSelect.value === 'Other') {
                customRoleInput.style.display = 'block';
                customRoleInput.setAttribute('required', 'required');
            } else {
                customRoleInput.style.display = 'none';
                customRoleInput.removeAttribute('required');
            }
        }

        function openAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'block';
        }

        function closeAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'none';
        }

        function deleteStaff(id){
            if (confirm('Are you sure you want to delete this member?')) {
                var filter = "id=" + id;
                $.ajax({
                    url: "include/delete.php", // Ensure this file handles deletion logic
                    type: "POST",
                    data: {
                        table: 'staff',
                        filter: 'id=' + id
                    },
                    success: function(response) {
                        alert("Member Deleted Successfully!");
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