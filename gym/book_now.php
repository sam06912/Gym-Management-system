<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym12db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $package = $_POST['package'];

    $sql = "INSERT INTO users (name, email, package) VALUES ('$name', '$email', '$package')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<form action="book_now.php" method="post">
    <input type="hidden" name="name" value="name">
    <input type="hidden" name="email" value="email">
    <input type="hidden" name="package" value="Package">
    <button type="submit">Book Now</button>
</form>