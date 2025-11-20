<?php
include '../config.php';

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'addmember') {
        $full_name = $conn->real_escape_string($_POST['name']);
        $registration_date = date('Y-m-d');
        $age = (int)$_POST['age'];
        $address = $conn->real_escape_string($_POST['address']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $package = $conn->real_escape_string($_POST['package']);

        $sql = "INSERT INTO users (full_name, age, address, gender) VALUES ('$full_name', '$age', '$address', '$gender')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            $user_id = $conn->insert_id;
            $sql = "INSERT INTO membership (user_id, package, registration_date) VALUES ('$user_id', '$package', '$registration_date')";
            $query = mysqli_query($conn, $sql);

            if ($query) {
                header("Location: ../member.php");
            }
        } else {
            echo "Failed to add member!";
        }
    } elseif ($action == "addstaff") {
        $fullname = $conn->real_escape_string($_POST['name']);
        $address = $conn->real_escape_string($_POST['address']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $role = $conn->real_escape_string($_POST['role']);
        $salary = $conn->real_escape_string($_POST['salary']);
        $starting_time = $conn->real_escape_string($_POST['starting_time']);
        $ending_time = $conn->real_escape_string($_POST['ending_time']);

        // Format the working hours as "7:00 AM TO 3:00 PM"
        $working_hour = date('g:i A', strtotime($starting_time)) . ' TO ' . date('g:i A', strtotime($ending_time));

        $sql = "INSERT INTO staff (fullname, address, phone, role, salary, working_hour) VALUES ('$fullname', '$address', '$phone', '$role', '$salary', '$working_hour')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: ../staff.php");
        } else {
            echo "Failed to add staff!";
        }
    } elseif ($action == 'addtomembership') {
        $user_id = (int)$_POST['user_id'];
        $package = $conn->real_escape_string($_POST['package']);
        $registration_date = date('Y-m-d');

        $sql = "INSERT INTO membership (user_id, package, registration_date) VALUES ('$user_id', '$package', '$registration_date')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: ../member.php");
        } else {
            echo "Failed to add member!";
        }
    } elseif ($action == 'addpackage') {
        $name = $conn->real_escape_string($_POST['name']);
        $description = $conn->real_escape_string($_POST['description']);
        $duration = $conn->real_escape_string($_POST['duration']);
        $price = $conn->real_escape_string($_POST['price']);
        $discount_price = $conn->real_escape_string($_POST['discount_price']);
       // $max_members = $conn->real_escape_string($_POST['max_members']);
        $status = $conn->real_escape_string('active');

        $sql = "INSERT INTO packages(name, description, duration, price, discount_price,  status) VALUES ('$name', '$description', '$duration', '$price', '$discount_price', '$status')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: ../admin-package.php");
        } else {
            echo "Failed to add package!";
        }
    } 
}
?>