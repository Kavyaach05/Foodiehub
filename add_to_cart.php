<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "foodiehub"; // make sure your DB name is correct

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read POST data from fetch()
if (isset($_POST['item']) && isset($_POST['plate'])) {
    $item = $_POST['item'];
    $plate = $_POST['plate'];

    // Insert into cart table (make sure table name & columns exist)
    $sql = "INSERT INTO cart (item_name, plate_type) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $item, $plate);

    if ($stmt->execute()) {
        echo "Item added successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request";
}

$conn->close();
?>
