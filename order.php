<?php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "foodiehub";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Get POST data
$email = isset($_POST['email']) ? $_POST['email'] : '';
$cart = isset($_POST['cart']) ? $_POST['cart'] : '';

if (empty($email) || empty($cart)) {
    echo json_encode(["status" => "error", "message" => "Email or cart is empty"]);
    exit;
}

$cartItems = json_decode($cart, true);
if (!$cartItems) {
    echo json_encode(["status" => "error", "message" => "Invalid cart data"]);
    exit;
}

// Prepare insert
$stmt = $conn->prepare("INSERT INTO orders (email, item_name, plate, price, order_time) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("sssd", $emailParam, $itemParam, $plateParam, $priceParam);

// Insert each item
foreach ($cartItems as $item) {
    $emailParam = $email;
    $itemParam = $item['name'];
    $plateParam = $item['plate'];
    $priceParam = $item['price'];
    $stmt->execute();
}

$stmt->close();
$conn->close();

echo json_encode(["status" => "success", "message" => "Order stored successfully"]);
?>
