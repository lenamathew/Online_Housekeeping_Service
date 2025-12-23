<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="search.css">
</head>
<body>
    <?php
    include 'search_header.php';

    // Database connection
    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $db = "project_work";
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Define search value and execute query
    $search_value = $_POST['Search'] ?? '';
    $sql = "SELECT s.Service_ID, s.Service_Name, s.Service_Description, s.image_url, 
                   ss1.Size_ID AS Small_Size_ID, ss1.Price AS Small_Price, ss1.Dimensions AS Small_Dimensions, 
                   ss2.Size_ID AS Medium_Size_ID, ss2.Price AS Medium_Price, ss2.Dimensions AS Medium_Dimensions, 
                   ss3.Size_ID AS Large_Size_ID, ss3.Price AS Large_Price, ss3.Dimensions AS Large_Dimensions
            FROM servicecategory s
            LEFT JOIN service_sizes ss1 ON s.Service_ID = ss1.Service_ID AND ss1.Size_Type = 'small'
            LEFT JOIN service_sizes ss2 ON s.Service_ID = ss2.Service_ID AND ss2.Size_Type = 'medium'
            LEFT JOIN service_sizes ss3 ON s.Service_ID = ss3.Service_ID AND ss3.Size_Type = 'large'
            WHERE s.Service_Name LIKE '%$search_value%'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="product-container">'; // Start product container
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="product-card">
                    <div class="product-image">
                        <img src="' . htmlspecialchars($row['image_url'], ENT_QUOTES, 'UTF-8') . '" alt="Service Image">
                    </div>
                    <div class="product-details">
                        <h1 class="product-title">' . htmlspecialchars($row['Service_Name'], ENT_QUOTES, 'UTF-8') . '</h1>
                        <p class="product-description">' . htmlspecialchars($row['Service_Description'], ENT_QUOTES, 'UTF-8') . '</p>
                    </div>
                    <div class="product-actions">
                        <form action="cart.php" method="POST">
                            <select id="size-' . $row['Service_ID'] . '" name="size_id" onchange="updatePriceAndDetails(this, ' . $row['Service_ID'] . ')">
                                <option value="' . htmlspecialchars($row['Small_Size_ID'], ENT_QUOTES, 'UTF-8') . '" data-price="' . htmlspecialchars($row['Small_Price'], ENT_QUOTES, 'UTF-8') . '">Small (' . htmlspecialchars($row['Small_Dimensions'], ENT_QUOTES, 'UTF-8') . ')</option>
                                <option value="' . htmlspecialchars($row['Medium_Size_ID'], ENT_QUOTES, 'UTF-8') . '" data-price="' . htmlspecialchars($row['Medium_Price'], ENT_QUOTES, 'UTF-8') . '">Medium (' . htmlspecialchars($row['Medium_Dimensions'], ENT_QUOTES, 'UTF-8') . ')</option>
                                <option value="' . htmlspecialchars($row['Large_Size_ID'], ENT_QUOTES, 'UTF-8') . '" data-price="' . htmlspecialchars($row['Large_Price'], ENT_QUOTES, 'UTF-8') . '">Large (' . htmlspecialchars($row['Large_Dimensions'], ENT_QUOTES, 'UTF-8') . ')</option>
                            </select>
                            <input type="hidden" name="service_name" value="' . htmlspecialchars($row['Service_Name'], ENT_QUOTES, 'UTF-8') . '">
                            <input type="hidden" id="price-' . $row['Service_ID'] . '" name="cost" value="' . htmlspecialchars($row['Small_Price'], ENT_QUOTES, 'UTF-8') . '">
                            <input type="hidden" name="service_id" value="' . htmlspecialchars($row['Service_ID'], ENT_QUOTES, 'UTF-8') . '">
                            <input type="hidden" name="image_url" value="' . htmlspecialchars($row['image_url'], ENT_QUOTES, 'UTF-8') . '">
                            <label for="quantity">Quantity:</label>
                            <input type="number" name="quantity" value="1" min="1">
                            <button type="submit" class="add-to-cart">Add to Cart</button>
                        </form>
                    </div>
                </div>';
        }
        echo '</div>'; // Close product container
    } else {
        echo '<p>No services found for your search.</p>';
    }

    // Close the connection
    mysqli_close($conn);
    ?>
    <script>
        function updatePriceAndDetails(selectElement, serviceId) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            document.getElementById('price-' + serviceId).value = price;
        }
    </script>
</body>
</html>
