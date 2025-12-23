<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
</head>
<body>
    <h1>Your Cart</h1>

    <?php
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        echo '<table border="1">';
        echo '<tr><th>Service Name</th><th>Cost</th><th>Quantity</th><th>Total</th></tr>';

        $total_cost = 0;
        foreach ($_SESSION['cart'] as $item) {
            $item_total = $item['cost'] * $item['quantity'];
            echo '<tr>';
            echo '<td>'.$item['service_name'].'</td>';
            echo '<td>'.$item['cost'].'</td>';
            echo '<td>'.$item['quantity'].'</td>';
            echo '<td>'.$item_total.'</td>';
            echo '</tr>';

            $total_cost += $item_total;
        }

        echo '<tr><td colspan="3">Total Cost</td><td>'.$total_cost.'</td></tr>';
        echo '</table>';

        // Option to proceed to checkout or empty cart
        echo '<br><a href="checkout.php">Proceed to Checkout</a>';
        echo '<br><a href="empty_cart.php">Empty Cart</a>';

    } else {
        echo '<p>Your cart is empty.</p>';
    }
    ?>
</body>
</html>