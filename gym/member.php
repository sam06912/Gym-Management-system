<?php
include 'config.php';
$current_page = basename($_SERVER['PHP_SELF']);
$sql = "SELECT * FROM packages ";
$result = mysqli_query($conn, $sql);
$packages = mysqli_fetch_all($result, MYSQLI_ASSOC);

$sql = "SELECT * FROM membership ";
$result = mysqli_query($conn, $sql);
$members = mysqli_fetch_all($result, MYSQLI_ASSOC);
foreach ($members as $key => $member) {
    $sql = "SELECT * FROM users WHERE id = " . $member['user_id'];
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);
    $members[$key]['name'] = $user['full_name'];
    $members[$key]['age'] = $user['age'];
    $members[$key]['address'] = $user['address'];
    $members[$key]['gender'] = $user['gender'];
    $sql2 = "SELECT * FROM packages WHERE id = " . $member['package'];
    $result2 = mysqli_query($conn, $sql2);
    $package = mysqli_fetch_assoc($result2);
    $members[$key]['package'] = $package['name'];
}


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

        .add-member-btn {
            margin: 20px 0;
        }

        .add-member-btn button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .add-member-btn button:hover {
            background-color: #45a049;
        }

        .sidebar ul li a.active {
            background-color: #4CAF50;
            color: white;
        }

        .hidden {
            display: none;
        }
        /* Payment Status Dropdown Styling - Matching Gender Dropdown */
.payment-select {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 14px;
    color: #374151;
    background-color: #f9fafb;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 100%;
    max-width: 150px;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 16px;
}

.payment-select:hover {
    border-color: #9ca3af;
    background-color: #fff;
}

.payment-select:focus {
    outline: none;
    border-color: #4CAF50;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
}

/* Payment Status Options - Colored Text */
.payment-select option {
    padding: 8px;
    background-color: white;
}

.payment-select option[value="Paid"] {
    color:rgb(7, 7, 7);
}

.payment-select option[value="Unpaid payment"] {
    color:rgb(7, 7, 7);
}

.payment-select option[value="partial payment"] {
    color: rgb(7, 7, 7);
}

/* Selected Value Styling */
.payment-select[value="Paid"] {
    color:rgb(1, 1, 1);
    font-weight: 500;
}

.payment-select[value="Unpaid payment"] {
    color:rgb(1, 1, 1);
    font-weight: 500;
}

.payment-select[value="partial payment"] {
    color:rgb(1, 1, 1);
    font-weight: 500;
}

/* Table Cell Adjustment */
td select.payment-select {
    margin: 0;
    display: inline-block;
}

    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Gym Dashboard</h2>
        <ul>
            <li><a href="adminpanel.php" class="<?php echo ($current_page == 'adminpanel.php') ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="member.php" class="<?php echo ($current_page == 'member.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Members</a></li>
            <li><a href="admin-package.php" class="<?php echo ($current_page == 'admin-package.php') ? 'active' : ''; ?>"><i class="fas fa-dumbbell"></i> Packages</a></li>
            
            <li><a href="staff.php" class="<?php echo ($current_page == 'staff.php') ? 'active' : ''; ?>"><i class="fas fa-user-tie"></i> Staff</a></li>
            <li><a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Members Details</h1>
            <div class="admin-welcome">
                <i class="fas fa-user-circle"></i>
                <span>Welcome Admin</span>
            </div>
        </div>

        <!-- Add Member Button -->
        <div class="add-member-btn">
            <button onclick="openAddMemberModal()"><i class="fas fa-plus"></i> Add Member</button>
        </div>

        <!-- Members Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Registration Date</th>
                        <th>Age</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>Package</th>
                        <th>Payment Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td><?= htmlspecialchars($member['name']) ?></td>
                            <td><?= htmlspecialchars($member['registration_date']) ?></td>
                            <td><?= htmlspecialchars($member['age']) ?></td>
                            <td><?= htmlspecialchars($member['address']) ?></td>
                            <td><?= htmlspecialchars($member['gender']) ?></td>
                            <td><?= htmlspecialchars($member['package']) ?></td>
                            <td>
                                <select name="payment" class="payment-select" data-member-id="<?= $member['id'] ?>">
                                    <option value="Paid" <?= $member['payment_status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                                    <option value="Unpaid payment" <?= $member['payment_status'] == 'Unpaid' ? 'selected' : '' ?>>Unpaid</option>
                                    <option value="partial payment" <?= $member['payment_status'] == 'partial payment' ? 'selected' : '' ?>>Partially Paid</option>
                                </select>
                            </td>
                            <td>
                                <button class="edit-btn hidden" data-member-id="<?= $member['id'] ?>" onclick="editMember(<?= $member['id'] ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="delete-btn" onclick="deleteMember(<?= $member['id'] ?>)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Add Member Modal -->
        <div id="addMemberModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeAddMemberModal()">&times;</span>
                <h2>Add New Member</h2>
                <form action="include/emp.php" method="POST">
                    <input type="text" name="action" value="addmember" hidden>
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>

                    <!-- <label for="registrationDate">Registration Date:</label>
                    <input type="date" id="registrationDate" name="registrationDate" required> -->

                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" required>

                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" required>

                    <label for="gender">Gender:</label>
                    <select id="gender" name="gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>

                    <label for="package">Package:</label>
                    <select id="package" name="package" required>
                        <option value="" selected>Select Package</option>
                        <?php foreach ($packages as $package): ?>
                            <option value="<?php echo $package['id']; ?>"><?php echo $package['name']; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Add Member</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Open Add Member Modal
        function openAddMemberModal() {
            document.getElementById('addMemberModal').style.display = 'block';
        }

        // Close Add Member Modal
        function closeAddMemberModal() {
            document.getElementById('addMemberModal').style.display = 'none';
        }

        // Handle Add Member Form Submission
        document.getElementById('addMemberForm').addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Member added successfully!'); // Replace with actual functionality
            closeAddMemberModal();
        });

        // Delete Member Function
        function deleteMember(id) {
            if (confirm('Are you sure you want to delete this member?')) {
                var filter = "id=" + id;
                $.ajax({
                    url: "include/delete.php", // Ensure this file handles deletion logic
                    type: "POST",
                    data: {
                        table: 'membership',
                        filter: filter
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const selects = document.querySelectorAll('.payment-select');

            if (selects.length === 0) {
                console.warn("No .payment-select elements found. Check your PHP output.");
                return;
            }

            selects.forEach(function(select) {
                select.addEventListener('change', function() {
                    const memberId = this.getAttribute('data-member-id');
                    const editButton = document.querySelector(`.edit-btn[data-member-id="${memberId}"]`);

                    if (editButton) {
                        editButton.classList.remove('hidden');
                    } else {
                        console.warn(`No edit button found for member ID: ${memberId}`);
                    }
                });
            });
        });

        function editMember(id) {
            const  status = document.querySelector(`.payment-select[data-member-id="${id}"]`).value;
            // alert(`Editing member with ID: ${id} with status: ${status} `); 
            $.ajax({
                url: "changepayment.php",
                type: "POST",
                data: {
                
                    id: id,
                    payment_status: status
                },
                success: function(response) {
                    alert("Member Updated Successfully!");
                    location.reload(); // Refresh the page after update
                },
                error: function(xhr, status, error) {
                    console.error("Error updating member:", status, error);
                }
            });
            

        }
    </script>

</body>

</html>