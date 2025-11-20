
<?php
    include "config.php";
    $id= (int)$_POST['id'];
    $payment_status = $conn->real_escape_string($_POST['payment_status']);
    $sql = "UPDATE membership SET payment_status='$payment_status' WHERE id='$id'";
    $query= mysqli_query($conn,$sql);
    if($query){
        echo "Payment status updated successfully!";
    }else{
        echo "Failed to update payment status!";
    }

?>