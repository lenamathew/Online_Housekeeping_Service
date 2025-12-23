<?php
// Include the database connection file
include 'db_connection.php';
// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Query to count the number of rows in the register table (assuming each row represents a booking/customer)
$sql = "SELECT COUNT(*) AS total_cust FROM register";
$result = mysqli_query($conn, $sql);
// Fetch the result
$row = mysqli_fetch_assoc($result);
$totalBookings = $row['total_cust'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="my_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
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


        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Dashboard</h2>
            <div class="sidebar-item">
                <a href="#staff"><i class="fas fa-user-tie"></i> Staff</a>
                <div class="dropdown">
                    <a href="view_delete_staff.php">View/delete Staff</a>
                    <a href="add_staff.php">Add Staff</a>
                    <a href="edit_staff.php">Edit Staff</a>
                </div>
            </div>
            <div class="sidebar-item">
                <a href="#customer"><i class="fas fa-users"></i> Customer</a>
                <div class="dropdown">
                    <a href="delete_cust.php">View/Delete Customers</a>
                    <a href="edit_cust.php">Edit Customer</a>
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
                    <a href="view_delete_item.php">View Supplies</a>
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
            </div>

            
            <div class="sidebar-item">
                <a href="#feedback"><i class="fas fa-comments"></i> Feedback</a>
                <div class="dropdown">
                    <a href="feedback.php">View Feedback</a>
                    
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            
            
        </main>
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
