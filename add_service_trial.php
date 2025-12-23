<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar - Add Service</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link  rel="stylesheet" href="sidebar.css">

<style>

/* Add Service Form Styling */
.form-container {
    padding: 20px;
    margin-left: 250px; /* Ensure content is pushed away from sidebar */
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 40%;
    margin-top: 40px;
    margin: 40px auto; /* Centering the form horizontally and adding margin at the top */
  
}

.add-service-form label {
    font-weight: bold;
    display: block;
    margin: 10px 0 5px;
}

.add-service-form input,
.add-service-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.add-service-form button {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 12px 20px;
    cursor: pointer;
    border-radius: 5px;
}

.add-service-form button:hover {
    background-color: #45a049;
}

h2 {
    text-align: center; /* Centers the heading */
}
</style>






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
            <a href="delete_cust.php"> View/Delete Customer</a>
                   <a href="edit_cust.php">Edit Customers</a>
               
            </div>
        </div>
        <div class="sidebar-item">
            <a href="#service"><i class="fas fa-concierge-bell"></i> Service</a>
            <div class="dropdown">
                <a href="search.php">View Services</a>
                <a href="add_service.php">Add Service</a>
                <a href="edit_service.html">Edit Service</a>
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
                <a href="view_feedback.html">View Feedback</a>
                <a href="respond_feedback.html">Respond to Feedback</a>
            </div>
        </div>
    </div>

    <!-- Main Content Area for Add Service Form -->
    <div class="content">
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
                    <span class="admin-name">Kageyama</span>
                    <img src="./images/oi.jfif" alt="Admin Profile" class="profile-pic">
                </div>
            </div>
        </div>

        <!-- Add Service Form -->
        <div class="form-container">
           
            <form action="add_service_trial.php" method="POST" class="add-service-form">
            <h2>Add Service</h2>
            <br><br><br>
                <label for="service_name">Service Name:</label>
                <input type="text" id="service_name" name="service_name" required>

                <label for="service_type">Service Type:</label>
                <input type="text" id="service_type" name="service_type" required>

                <label for="service_description">Service Description:</label>
                <textarea id="service_description" name="service_description" rows="4" required></textarea>

                <label for="room_type">Room Type:</label>
                <input type="text" id="room_type" name="room_type" required>

                <label for="cost">Cost:</label>
                <input type="number" id="cost" name="cost" step="0.01" required>

                <label for="num_staff">Number of Staff:</label>
                <input type="number" id="num_staff" name="num_staff" required>

                <label for="image_url">Image URL:</label>
                <input type="text" id="image_url" name="image_url" required>

                <button type="submit" name="submit">Add Service</button>
            </form>
        </div>
    </div>

    <script>
        // Toggle dropdown visibility in sidebar
        document.querySelectorAll('.sidebar-item > a').forEach(item => {
            item.addEventListener('click', function() {
                this.nextElementSibling.classList.toggle('show');
            });
        });
    </script>


    <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'db_connection.php';
    // Prepare and bind parameters to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO servicecategory 
        (service_name, service_type, service_description, room_type, cost, num_staff, image_url) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        // Bind parameters: "ssssdii" to match the fields
        $stmt->bind_param(
            "ssssdii",  // s = string, d = double, i = integer
            $_POST['service_name'], 
            $_POST['service_type'], 
            $_POST['service_description'], 
            $_POST['room_type'], 
            $_POST['cost'], 
            $_POST['num_staff'], 
            $_POST['image_url']
        );
        // Execute the statement
        if ($stmt->execute()) {
            echo "<p class='success'>Service added successfully!</p>";
        } else {
            echo "<p class='error'>Error: " . $stmt->error . "</p>";
        }
        // Close the statement
        $stmt->close();
    } else {
        echo "<p class='error'>Error preparing statement: " . $conn->error . "</p>";
    }
    // Close the database connection
    $conn->close();
}
?>


</body>
</html>
