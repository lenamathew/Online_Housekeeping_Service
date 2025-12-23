<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="view_delete_staff.css">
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
                <a href="view_customers.html">View Customers</a>
               
                <a href="delete_customer.html">Delete Customer</a>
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
                <a href="view_supplies.html">View Supplies</a>
                <a href="add_supply.html">Add Supply</a>
                <a href="edit_supply.html">Edit Supply</a>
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
                    <span class="admin-name">admin</span>
                    <img src="./images/oi.jfif" alt="Admin Profile" class="profile-pic">
                </div>
            </div>
             </div>

        </div>
        <div class="sidebar-item">
            <a href="#feedback"><i class="fas fa-comments"></i> Feedback</a>
            <div class="dropdown">
                <a href="feedback.html">View Feedback</a>
                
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
        <!-- Edit Staff Section -->
        <section id="view-staff" class="section">
            <h2>Edit Services</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service Name</th>
                        <th>Service Type</th>
                        <th>Service Description</th>
                        <th>Cost</th>
                        <th>Image</th>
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
                    $result = mysqli_query($conn, "SELECT * FROM servicecategory");

                    if (!$result) {
                        echo "Error fetching users: " . mysqli_error($conn);
                    } else {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                        echo "<td>" . $row['Service_id'] . "</td>";
                        echo "<td>" . $row['Service_Name'] . "</td>";
                        echo "<td>" . $row['Service_Type'] . "</td>";
                         echo "<td>" . $row['Service_description'] . "</td>";
                         echo "<td>" . $row['Cost'] . "</td>";

                           // Check if there is an image URL and display the image
            $image_url = $row['image_url'];
            if (!empty($image_url)) {
                echo "<td><img src='" . $image_url . "' alt='" . $row['Service_Name'] . "' width='100' height='100'></td>";
            } else {
                echo "<td>No image available</td>";
            }
                            // Create a POST form for editing
                            echo "<td>
                                <form action='edit_services.php' method='POST' onsubmit='return confirm(\"Are you sure you want to edit this record?\")'>
                                      <input type='hidden' name='service_id' value='" . $row['Service_id'] . "'>
                                      <button type='submit'>Edit</button>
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
</body>
</html>
