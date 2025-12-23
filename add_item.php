<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
    
    <link rel="stylesheet" href="staff_form.css">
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
                <a href="view_customers.html">View Customers</a>
                
                <a href="edit_customer.html">Edit Customer</a>
            </div>
        </div>



        
<div class="sidebar-item">
            <a href="#payment"><i class="fas fa-dollar-sign"></i> Vendors</a>
            <div class="dropdown">
                <a href="view_payments.html">View/Delete Vendor</a>
                <a href="add_vendor.php">Add Vendor</a>
                <a href="edit_payment.html">Edit Vendor</a>
            </div>
               

         </div>
 

        <div class="sidebar-item">
            <a href="#service"><i class="fas fa-concierge-bell"></i> Service</a>
            <div class="dropdown">
                <a href="view_services.html">View Services</a>
                <a href="add_service.html">Add Service</a>
                <a href="edit_service.html">Edit Service</a>
            </div>
        </div>
        <div class="sidebar-item">
            <a href="#supplies"><i class="fas fa-boxes"></i> Supplies</a>
            <div class="dropdown">
                <a href="view_supplies.html">View/Delete Supplies</a>
                <a href="add_item.php">Add Supply</a>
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
                    <span class="admin-name">Bheema</span>
                    <img src="admin-profile.png" alt="Admin Profile" class="profile-pic">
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
      <?php
         include"sidebar.php";
         ?>
    
    <!-- Main content area where the form will go -->
    <div class="main-content">
        <h1>Add Item</h1>
        <form action="item_form.php" method="POST" class="form">
            <label for="itemname">Item Name:</label>
            <input type="text" id="iname" name="iname" required>
            
            <label for="description">description:</label>
            <input type="text" id="description" name="description" required>
            
            <label for="quantity">quantity:</label>
            <input type="text" id="quantity" name="quantity" required>
            
            
            
            
            
            <button type="submit">Add</button>
        </form>
    </div>
    <script>

document.querySelectorAll('.sidebar-item > a').forEach(item => {
            item.addEventListener('click', function() {
                this.nextElementSibling.classList.toggle('show');
            });
        });
        
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.sidebar-item > a').forEach(item => {
            item.addEventListener('click', function () {
                this.nextElementSibling.classList.toggle('show');
            });
        });
    });

      

    </script>
</body>
</html>
