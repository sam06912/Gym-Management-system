<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - Gym Management System</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include "sidebar.php" ?>

    <div class="main-content">
        <div class="header">
            <h1>Employee Details</h1>
            <div class="admin-welcome">
                <i class="fas fa-user-circle"></i>
                <span>Welcome Admin</span>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Address</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                        <th>Salary (Monthly)</th>
                        <th>Working Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Accountant -->
                    <tr>
                        <td>Ramesh kumar</td>
                        <td>teku, Kathmandu</td>
                        <td>Ramesh123@gmail.com</td>
                        <td>98417363731</td>
                        <td>Accountant</td>
                        <td>Rs17,500</td>
                        <td>9 AM - 5 PM</td>
                        <td><button class="edit-btn" onclick="editEmployee(1)"><i class="fas fa-edit"></i> Edit</button></td>
                    </tr>
                    <!-- Trainers -->
                    <tr>
                        <td>Ramhesor Singh</td>
                        <td>tokha, Kathmandu</td>
                        <td>Ramhes12@gmail.com</td>
                        <td>9841232423</td>
                        <td>Trainer</td>
                        <td>Rs2,800</td>
                        <td>6 AM - 2 PM</td>
                        <td><button class="edit-btn" onclick="editEmployee(2)"><i class="fas fa-edit"></i> Edit</button></td>
                    </tr>
                    <tr>
                        <td>Sulav Shrestha</td>
                        <td>Ason, Kathmandu</td>
                        <td>Suluv12@gmail.com</td>
                        <td>9845182821</td>
                        <td>Trainer</td>
                        <td>Rs2,800</td>
                        <td>2 PM - 10 PM</td>
                        <td><button class="edit-btn" onclick="editEmployee(3)"><i class="fas fa-edit"></i> Edit</button></td>
                    </tr>
                    <tr>
                        <td>Saroj Pant</td>
                        <td>Baneshwor, Kathmandu</td>
                        <td>Saroj123@gmail.com</td>
                        <td>9872131311</td>
                        <td>Trainer</td>
                        <td>Rs2,800</td>
                        <td>8 AM - 4 PM</td>
                        <td><button class="edit-btn" onclick="editEmployee(4)"><i class="fas fa-edit"></i> Edit</button></td>
                    </tr>
                    <tr>
                        <td>Pushkar Pradhan</td>
                        <td>Soyambhu, Kathmandu</td>
                        <td>Pushkar123@gmail.com</td>
                        <td>9876337382</td>
                        <td>Trainer</td>
                        <td>Rs2,800</td>
                        <td>10 AM - 6 PM</td>
                        <td><button class="edit-btn" onclick="editEmployee(5)"><i class="fas fa-edit"></i> Edit</button></td>
                    </tr>
                    <tr>
                        <td>Rita Maharjan</td>
                        <td>Thamel, Kathmandu</td>
                        <td>Rita123@gmail.com</td>
                        <td>9872345761</td>
                        <td>Trainer</td>
                        <td>Rs2,800</td>
                        <td>12 PM - 8 PM</td>
                        <td><button class="edit-btn" onclick="editEmployee(6)"><i class="fas fa-edit"></i> Edit</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function editEmployee(id) {
            alert(`Editing employee with ID: ${id}`); // Replace with actual edit functionality
            // Example: Redirect to an edit page or open a modal
            // window.location.href = `edit-employee.html?id=${id}`;
        }
    </script>
</body>
</html>