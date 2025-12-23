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
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Font Awesome -->
    <style>
      

 
    </style>
</head>
<body>
    <div class="wholeContainer">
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
                    <span class="admin-name">Bheema</span>
                    <img src="admin-profile.png" alt="Admin Profile" class="profile-pic">
                </div>
            </div>
        </div>
        <div class="sidebar">
            <div class="module-box">
                <a href="#customer-management"><i class="fas fa-users"></i> Customer</a>
                <div class="dropdown-content">
                    <a href="#view-customers">View Customers</a>
                    <a href="#add-customer">Add Customer</a>
                    <a href="#edit-customer">Edit Customer</a>
                </div>
            </div>
            <div class="module-box">
                <a href="admin_dashboard.php"><i class="fas fa-user-tie"></i> Staff</a>
                <div class="dropdown-content">
                    <a href="#view-staff">View Staff</a>
                    <a href="#add-staff">Add Staff</a>
                    <a href="#edit-staff">Edit Staff</a>
                </div>
            </div>
            <div class="module-box">
                <a href="add_service.php"><i class="fas fa-concierge-bell"></i> Service</a>
                <div class="dropdown-content">
                    <a href="#view-services">View Services</a>
                    <a href="#add-service">Add Service</a>
                    <a href="#edit-service">Edit Service</a>
                </div>
            </div>
            <div class="module-box">
                <a href="#booking-management"><i class="fas fa-calendar-check"></i> Booking</a>
                <div class="dropdown-content">
                    <a href="#view-bookings">View Bookings</a>
                    <a href="#add-booking">Add Booking</a>
                    <a href="#edit-booking">Edit Booking</a>
                </div>
            </div>
            <div class="module-box">
                <a href="#supplies-management"><i class="fas fa-boxes"></i> Supplies</a>
                <div class="dropdown-content">
                    <a href="#view-supplies">View Supplies</a>
                    <a href="#add-supply">Add Supply</a>
                    <a href="#edit-supply">Edit Supply</a>
                </div>
            </div>
            <div class="module-box">
                <a href="#payment-management"><i class="fas fa-dollar-sign"></i> Payment</a>
                <div class="dropdown-content">
                    <a href="#view-payments">View Payments</a>
                    <a href="#add-payment">Add Payment</a>
                    <a href="#edit-payment">Edit Payment</a>
                </div>
            </div>
            <div class="module-box">
                <a href="#feedback-management"><i class="fas fa-comments"></i> Feedback</a>
                <div class="dropdown-content">
                    <a href="#view-feedback">View Feedback</a>
                    <a href="#respond-feedback">Respond to Feedback</a>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div id="line"></div>
            <h1>Welcome to the Admin Dashboard</h1>
            <div class="widgets">
                <div class="widget">
                    <h2>Total Bookings</h2>
                </div>
                <div class="widget">
                    <h2>Total Customers</h2>
                    <p><?php echo $totalBookings; ?></p>
                </div>
                <div class="widget">
                    <h2>Total Staff</h2>
                    <p>50</p> <!-- You can update this based on your database if needed -->
                </div>
                <div class="widget">
                    <h2>Pending Tasks</h2>
                    <p>8</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>






