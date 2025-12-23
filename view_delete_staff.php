<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view and delete staff</title>
    <link rel="stylesheet" href="view_delete_staff.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="sidebar">
        <h2>Admin Dashboard</h2>
        <div class="sidebar-item">
            <a href="#staff"><i class="fas fa-user-tie"></i> Staff</a>
            <div class="dropdown">
                <a href="view_delete_staff.php">View Staff</a>
                <a href="add_staff.php">Add Staff</a>
                <a href="edit_staff.php">Edit Staff</a>
            </div>
        </div>
        <div class="sidebar-item">
            <a href="#customer"><i class="fas fa-users"></i> Customer</a>
            <div class="dropdown">
                <a href="customer_view.php">View Customers</a>
                <a href="delete_cust.php"> Delete Customer</a>
            </div>
        </div>


        
       <div class="sidebar-item">
            <a href="#payment"><i class="fas fa-dollar-sign"></i> Vendors</a>
            <div class="dropdown">
                <a href="view_delete_vendor.php">View/Delete Vendor</a>
                <a href="add_vendor.php">Add Vendor</a>
                <a href="edit_vendor.php">Edit Vendor</a>
            </div>
            </div>


        <div class="sidebar-item">
            <a href="#service"><i class="fas fa-concierge-bell"></i> Service</a>
            <div class="dropdown">
                <a href="search.php">View Services</a>
                <a href="add_service_trial.php">Add Service</a>
                <a href="edit_services.php">Edit Service</a>
            </div>
        </div>
        <div class="sidebar-item">
            <a href="#supplies"><i class="fas fa-boxes"></i> Supplies</a>
            <div class="dropdown">
                <a href="view_item.php">View Supplies</a>
                <a href="add_item.php">Add Supply</a>
                <a href="edit_item.php">Edit Supply</a>
            </div>
        </div>
        <div class="sidebar-item">
            <a href="#payment"><i class="fas fa-dollar-sign"></i> Payment</a>
            <div class="dropdown">
                <a href="view_payments.html">View Payments</a>
                <a href="add_payment.html">Add Payment</a>
                <a href="edit_payment.html">Edit Payment</a>
            </div>

              <div class="header">
            <div class="headerLeftSide">
                <div class="logo">
                    <img src="./images/UC (3).png" height="90" width="90">
                </div>
                <div class="name">
                    URBAN CLEAN
                </div>
            </div>
            <div class="headerRightSide">
                <div class="admin-profile">
                    <span class="admin-name">Admin</span>
                    <img src="./images/oi.jfif" alt="Admin Profile" class="profile-pic">
                </div>
            </div>
             </div>

        </div>
        <div class="sidebar-item">
            <a href="#feedback"><i class="fas fa-comments"></i> Feedback</a>
            <div class="dropdown">
                <a href="view_feedback.html">View Feedback</a>
                <a href="respond_feedback.html">Respond to Feedback</a>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.sidebar-item > a').forEach(item => {
            item.addEventListener('click', function() {
                this.nextElementSibling.classList.toggle('show');
            });
        });
    </script>
</body>
</html>










    <!-- Main container -->
    <div class="container">
        <!-- View/Delete Staff Section -->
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

        
            <form action="delete_user.php" method="POST">
                
            </form>
        </section>
    </div>
</body>
</html>
