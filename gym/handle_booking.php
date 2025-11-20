<?php
    include "config.php";
    $user_id = (int)$_POST['user_id'];
    $package = $conn->real_escape_string($_POST['package_id']);
    $registration_date = date('Y-m-d');
        $sql = "INSERT INTO membership (user_id, package, registration_date) VALUES ('$user_id', '$package', '$registration_date')";
        $query= mysqli_query($conn,$sql);
        if($query){
            header("Location: index.php");
        }else{
            echo "Failed to add member!";
        }

?>