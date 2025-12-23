<?php
include 'db_connection.php';

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch customers from the register table
$result = mysqli_query($conn, "SELECT * FROM register");

if (!$result) {
    die("Error fetching users: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View/Delete Customers</title>
    <link rel="stylesheet" href="admin_css.css"> <!-- Your custom CSS -->
</head>
<body>

    <div class="dashboard-container">
        <nav class="navbar">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="view_delete_customers.php">View/Delete Customers</a></li> <!-- Link to the new page -->
            </ul>
        </nav>

        <div class="main-content">
            <section id="view-customers" class="section">
                <h2>View/Delete Customers</h2>

                <!-- Customer table -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Number</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Loop through the result and display each customer in the table
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";  // Assuming 'id' is the primary key for the customers
                            echo "<td>" . $row['First_Name'] . "</td>";
                            echo "<td>" . $row['Last_Name'] . "</td>";
                            echo "<td>" . $row['Username'] . "</td>";
                            echo "<td>" . $row['Email'] . "</td>";
                            echo "<td>" . $row['Number'] . "</td>";
                            
                            // Create a POST form for deletion
                            echo "<td>
                                <form action='delete_customer.php' method='POST' onsubmit='return confirm(\"Are you sure you want to delete this customer?\")'>
                                    <input type='hidden' name='username' value='" . $row['Username'] . "'>
                                    <button type='submit'>Delete</button>
                                </form>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </section>
        </div>
    </div>
