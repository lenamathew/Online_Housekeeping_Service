<?php
// Database connection details
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

// Check the connection
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error);
} 

// Check if service_id and quantity are set
if (!empty($_POST['service_id']) && !empty($_POST['quantity'])) {
    $service_id = $_POST['service_id'];
    $quantity = $_POST['quantity'];
    
    // Fetch service details from servicecategory table
    $query = "SELECT * FROM servicecategory WHERE Service_id = '$service_id'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $service = mysqli_fetch_assoc($result);
        
        // Insert into cart table
        $insert_sql = "INSERT INTO cart (Service_id, Service_Name, Cost, Quantity)
                       VALUES ('$service_id', '{$service['Service_Name']}', '{$service['Cost']}', '$quantity')";
        
        if (mysqli_query($conn, $insert_sql)) {
            echo "Product added to cart successfully!";
        } else {
            echo "Error adding to cart: " . mysqli_error($conn);
        }
    } else {
        echo "Service not found.";
    }
} else {
    echo "Invalid input.";
}
header("Location: cart.php");
// Close the connection
mysqli_close($conn);
?>

