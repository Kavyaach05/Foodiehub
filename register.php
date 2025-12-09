<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "foodiehub";

// DB connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $name = $_POST['name'];
    $number = $_POST['number'];
    $address = $_POST['address'];

    $sql = "INSERT INTO users (email,password,name,number,address) VALUES (?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $email, $pass, $name, $number, $address);

    if ($stmt->execute()) {
        header("Location: home.html");
        exit;
    } else {
        header("Location: login.html?error=2"); // optional: handle register error
        exit;
    }
}
?>
