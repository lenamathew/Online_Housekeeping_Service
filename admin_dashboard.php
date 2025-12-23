<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_css.css">
</head>
<body>

    <div class="dashboard-container">
        <nav class="navbar">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="#view-staff">View/delete Staff</a></li>

            </ul>
        </nav>

        <div class="main-content">
            <section id="add-staff" class="section">
                <h2>Add Staff</h2>
                <form action="add_user.php" method="POST" class="form">
                    <label for="fname">First Name:</label>
                    <input type="text" id="fname" name="fname" required>

                    <label for="lname">Last Name:</label>
                    <input type="text" id="lname" name="lname" required>

                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="role">Role:</label>
                    <select id="role" name="role" required>
                        <option value="staff">Staff</option>
                    </select>

                    <button type="submit">Add</button>
                </form>

                <!-- delete user form here -->
                <h2>Delete User</h2>
                <form action="delete_user.php" method="POST">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    <button type="submit">Delete User</button>
                </form>
            </section>

            <section id="view-staff" class="section">
                <h2>View/Delete Staff</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        include 'db_connection.php';

                        // Check if the connection was successful
                        if (!$conn) {
                            die("Connection failed: " . mysqli_connect_error());
                        }

                        // Fetch users from the database
                        $result = mysqli_query($conn, "SELECT * FROM staff");

                        if (!$result) {
                            echo "Error fetching users: " . mysqli_error($conn);
                        } else {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['User_id'] . "</td>";
                                echo "<td>" . $row['first_name'] . "</td>";
                                echo "<td>" . $row['last_name'] . "</td>";
                                echo "<td>" . $row['username'] . "</td>";
                                echo "<td>" . $row['password'] . "</td>";
                                echo "<td>" . $row['Email'] . "</td>";
                                echo "<td>" . $row['Role'] . "</td>";
                                
                                // Create a POST form for deletion
                                echo "<td>
                                    <form action='delete_user.php' method='POST' onsubmit='return confirm(\"Are you sure you want to delete this record?\")'>
                                        <input type='hidden' name='username' value='" . $row['username'] . "'>
                                        <button type='submit'>Delete</button>
                                    </form>
                                </td>";
                                echo "</tr>";
                            }
                        }

                        ?>

                    </tbody>
                </table>
            </section>
        </div>
    </div>
</body>
</html>