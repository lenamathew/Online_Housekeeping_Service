<?php
session_start();
// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p>You must be logged in to view your cart.</p>";
    exit();
}
$customerId = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $serviceId = $_POST['service_id'];
    $sizeId = $_POST['size_id'];
    $cost = $_POST['cost'];
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 1; // Default to 1 if not set
    $serviceName = $_POST['service_name'];
    $imageUrl = $_POST['image_url'];
    include 'db_connection.php';
    include 'headers.php';
    // Get the dimensions and price from the service_sizes table
    $size_sql = "SELECT Dimensions, Price FROM service_sizes WHERE Size_ID = '$sizeId' AND Service_ID = '$serviceId'";
    $size_result = mysqli_query($conn, $size_sql);
    $size_row = mysqli_fetch_assoc($size_result);
    if ($size_row) {
        $dimensions = $size_row['Dimensions'];
        $price = $size_row['Price'];
    } else {
        // Handle error if size details are not found
        echo "<p>Error: Size details not found.</p>";
        exit();
    }
    // Check if the service already exists in the cart
    $check_sql = "SELECT * FROM cart WHERE customer_id = '$customerId' AND service_id = '$serviceId' AND size_id = '$sizeId'";
    $check_result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($check_result) > 0) {
        // Update the existing record if the service is already in the cart
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE customer_id = '$customerId' AND service_id = '$serviceId' AND size_id = '$sizeId'";
        mysqli_query($conn, $update_sql);
    } else {
        // Insert the new record into the cart (excluding dimensions if not in table)
        $insert_sql = "INSERT INTO cart (customer_id, service_id, size_id, service_name, cost, quantity, image_url) 
                       VALUES ('$customerId', '$serviceId', '$sizeId', '$serviceName', '$price', '$quantity', '$imageUrl')";
        mysqli_query($conn, $insert_sql);
    }
}
// Fetch cart items for the logged-in user
$cart_sql = "SELECT c.*, s.Service_Name, s.Service_Description, s.image_url, ss.Dimensions, ss.Price 
             FROM cart c 
             LEFT JOIN servicecategory s ON c.Service_id = s.Service_id 
             LEFT JOIN service_sizes ss ON c.Service_id = ss.Service_ID AND c.size_id = ss.Size_ID
             WHERE c.customer_id = '$customerId'";
$cart_result = mysqli_query($conn, $cart_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="new_cart.css">
</head>
<body>
    <h1>Your Cart</h1>
    <?php if ($cart_result && $cart_result->num_rows > 0): ?>
        <div class="cart-container">
            <?php while ($cart_row = $cart_result->fetch_assoc()): ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($cart_row['image_url'], ENT_QUOTES, 'UTF-8') ?>" alt="Service Image">
                    <div class="item-details">
                        <h2><?= htmlspecialchars($cart_row['Service_Name'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($cart_row['Service_Description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Dimensions:</strong> <?= htmlspecialchars($cart_row['Dimensions'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Cost:</strong> $<?= htmlspecialchars($cart_row['Price'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Quantity:</strong> <?= htmlspecialchars($cart_row['Quantity'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Buttons outside the loop to appear only once at the bottom -->
        <div class="cart-buttons">
            <!-- Continue Shopping Button -->
            <a href="search.php">
                <button>Continue Shopping</button>
            </a>

            <!-- Book Now Button -->
            <a href="booking.php">
                <button>Book Now</button>
            </a>
        </div>

    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
    <?php mysqli_close($conn); ?>
</body>
</html>
