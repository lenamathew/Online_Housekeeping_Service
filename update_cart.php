<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['update'])) {
    // Update quantity
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];
    $update_sql = "UPDATE cart SET quantity = $quantity WHERE cart_id = $cart_id";
    mysqli_query($conn, $update_sql);
    header("Location: cart.php");
}

if (isset($_POST['delete'])) {
    // Delete item
    $cart_id = $_POST['cart_id'];
    $delete_sql = "DELETE FROM cart WHERE cart_id = $cart_id";
    mysqli_query($conn, $delete_sql);
    header("Location: cart.php");
}

mysqli_close($conn);
?>
