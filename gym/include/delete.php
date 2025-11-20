<?php
    include'../config.php';
    $filter = $_POST['filter'];
    $table= $_POST['table'];
    $sql = "DELETE FROM $table WHERE $filter";
    $query= mysqli_query($conn,$sql);
    if($query){
        return true;
    }else{
        return false;
    }
?>