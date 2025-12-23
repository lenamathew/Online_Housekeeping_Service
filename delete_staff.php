<?php
include 'db_connection.php';

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle the search query if provided
$search_email = '';
if (isset($_POST['search_email'])) {
    $search_email = mysqli_real_escape_string($conn, $_POST['search_email']);
    $sql = "SELECT * FROM staff WHERE Email LIKE '%$search_email%'";
} else {
    $sql = "SELECT * FROM staff";
}

// Fetch users from the database
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching users: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View/Delete Staff/Customers</title>
    <link rel="stylesheet" href="newadmin_css.css">
</head>
<body>

    <div class="dashboard-container">
        <nav class="navbar">
            <h1>Admin Dashboard</h1>
            <ul>
                <li><a href="add_staff.php">Add Staff</a></li>
                <li><a href="view_delete.php">View/Delete Staff</a></li>
                <li><a href="add_service.php">Add Service</a></li>
            </ul>
        </nav>

        <div class="main-content">
            <section id="view-staff" class="section">
                <h2>View/Delete Staff/Customers</h2>

                
                <!-- Table of Users -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Loop through the result and display each user in the table
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['User_id'] . "</td>";
                            echo "<td>" . $row['first_name'] . "</td>";
                            echo "<td>" . $row['last_name'] . "</td>";
                            echo "<td>" . $row['username'] . "</td>";
                            echo "<td>" . $row['Email'] . "</td>";
                            echo "<td>" . $row['Role'] . "</td>";

                            // Create a POST form for deletion
                            echo "<td>
                                <form action='delete_staff.php' method='POST' onsubmit='return confirm(\"Are you sure you want to delete this record?\")'>
                                    <input type='hidden' name='username' value='" . $row['username'] . "'>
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

</body>
</html>
