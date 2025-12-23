<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <link rel="stylesheet" href="kitchen.css">
    <link rel="stylesheet" href="product_style.css">

    <style>
        table {
            border-spacing: 35px;
        }
    </style>
</head>
<body>
<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error);
}

// Define search value and execute query
$search_value = $_POST['Search'] ?? '';  
$search_sql = "SELECT * FROM servicecategory";
$result = mysqli_query($conn, $search_sql);

if ($result) {
    echo '<table>';
    while ($row = mysqli_fetch_array($result)) {  
        echo '<tr><td><div class="product-container">
                <div class="product-image">
                    <img src="'.$row['image_url'].'" alt="Service Image">
                </div>';
        
        echo '<div class="product-details">
                <h1 class="product-title">'.$row['Service_Name'].'</h1>
                <p class="product-price">Average Price: '.$row['Cost'].'</p>';
        echo '<p class="product-description">'.$row['Service_description'].'</p>';
        echo '<div class="product-actions">
                <form action="cart.php" method="POST">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1">
                    <input type="hidden" name="service_id" value="'.$row['Service_id'].'">
                    <input type="hidden" name="service_name" value="'.$row['Service_Name'].'">
                    <input type="hidden" name="cost" value="'.$row['Cost'].'">
                    <input type="hidden" name="image_url" value="'.$row['image_url'].'">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>
            </div></div></div></td></tr>';  
    }
    echo '</table>';
} else {
    echo "Error: " . mysqli_error($conn);
}

// Close the connection
mysqli_close($conn);  

