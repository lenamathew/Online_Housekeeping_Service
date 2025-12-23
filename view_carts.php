<?php


session_start();
    if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to add items to the cart.";
    // Optionally, redirect to login page:
    // header("Location: login.php");
    exit();  // Stop the script execution if the user is not logged 
    }
// Database connection
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

// Check if the connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the customer_id exists in the session
$customer_id = $_SESSION['customer_id'] ?? null;
if (!$customer_id) {
    echo "You must be logged in to view your cart.";
    exit;
}

// Query the cart items for the logged-in customer
$sql = "SELECT c.*, s.Service_Name, s.Service_Type, s.Service_Description 
        FROM cart c
        JOIN servicecategory s ON c.Service_ID = s.Service_ID
        WHERE c.Customer_ID = '$customer_id'";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<h2>Your Cart</h2>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<p>Service: " . htmlspecialchars($row['Service_Name'], ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>Size: " . htmlspecialchars($row['Room_Type'], ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>Price: $" . htmlspecialchars($row['Cost'], ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>Quantity: " . htmlspecialchars($row['Quantity'], ENT_QUOTES, 'UTF-8') . "</p>";
    }
} else {
    echo "<p>Your cart is empty.</p>";
}

// Close the connection
mysqli_close($conn);
?>

