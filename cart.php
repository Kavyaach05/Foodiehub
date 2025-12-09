<?php
include("db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $item = $_POST['item'];
    $size = $_POST['size'];

    // Extract price
    preg_match('/(\d+)$/', $size, $matches);
    $price = $matches[1];

    $stmt = $conn->prepare("INSERT INTO cart (item, size, price) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $item, $size, $price);
    $stmt->execute();
    $stmt->close();
}

header("Location: cart.html");
exit;
?>
