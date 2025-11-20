<?php
    $conn = new mysqli('localhost', 'root', '', 'gym12db');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
  
?>