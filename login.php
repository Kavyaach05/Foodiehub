<?php
session_start();
$conn = new mysqli("localhost", "root", "", "foodiehub");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['email'] = $email;
        header("Location: home.html");
        exit;
    } else {
        // Redirect back to login.html with error message
        header("Location: login.html?error=1");
        exit;
    }
}
?>
