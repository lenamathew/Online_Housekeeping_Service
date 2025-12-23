
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add Product/Service</title>
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .product-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        .product-form input,
        .product-form textarea,
        .product-form button {
            width: 90%;
            margin-bottom: 20px;
            margin-left: 15px;
            margin-right: 15px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .product-form textarea {
            resize: none;
        }
        .product-form input:focus,
        .product-form textarea:focus,
        .product-form button:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }
        .product-form button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .product-form button:hover {
            background-color: #0056b3;
        }
        .sidebar {
            margin-top: 20px;
        }
        .module-box {
            margin-bottom: 10px;
        }
        .module-box a {
            text-decoration: none;
            color: #007bff;
            display: flex;
            align-items: center;
        }
        .module-box a i {
            margin-right: 8px;
        }
        .module-box a:hover {
            text-decoration: underline;
        }
        /* File Input Styles */
        input[type="file"] {
            display: none;
        }
        label[for="itemImage"] {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            text-align: center;
        }
        label[for="itemImage"]:hover {
            background-color: #0056b3;
        }
        /* Responsive Styles */
        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 15px;
            }
            h1 {
                font-size: 24px;
            }
            .product-form input,
            .product-form textarea,
            .product-form button {
                font-size: 14px;
                padding: 10px;
            }
            label[for="itemImage"] {
                padding: 8px 15px;
            }
        }
    </style>
    <script>
        function validateForm(event) {
            event.preventDefault(); // Prevent form submission for validation
            const serviceName = document.getElementById('service_name').value.trim();
            const serviceType = document.getElementById('service_type').value.trim();
            const serviceDescription = document.getElementById('service_description').value.trim();
            const roomType = document.getElementById('room_type').value.trim();
            const cost = document.getElementById('cost').value.trim();
            const numStaff = document.getElementById('num_staff').value.trim();
            const itemImage = document.getElementById('itemImage').files[0];
            // Validate Service Name
            if (serviceName === "") {
                alert("Service Name is required.");
                return false;
            }
            // Validate Service Type
            if (serviceType === "") {
                alert("Service Type is required.");
                return false;
            }
            // Validate Service Description
            if (serviceDescription === "" || serviceDescription.length > 300) {
                alert("Service Description is required and must not exceed 300 characters.");
                return false;
            }
            // Validate Room Type
            if (roomType === "") {
                alert("Room Type is required.");
                return false;
            }
            // Validate Cost
            if (cost === "" || isNaN(cost) || parseFloat(cost) <= 0) {
                alert("Cost must be a positive number.");
                return false;
            }
            // Validate Number of Staff
            if (numStaff === "" || isNaN(numStaff) || parseInt(numStaff) <= 0) {
                alert("Number of Staff must be a positive integer.");
                return false;
            }
            // Validate File Upload
            if (!itemImage) {
                alert("An image must be uploaded.");
                return false;
            } else if (!itemImage.type.startsWith('image/')) {
                alert("The uploaded file must be an image.");
                return false;
            }
            // If all validations pass, submit the form
            document.querySelector('.product-form').submit();
        }
    </script>
</head>
<body>
 
    <div class="container">
        <h1><i class="fas fa-plus-circle"></i> Add Service</h1>
        
        <!-- Product/Service Form -->
        <form action="add_service.php" method="POST" class="product-form" enctype="multipart/form-data" onsubmit="validateForm(event)">
            <label for="service_name"><i class="fas fa-tag"></i> Service Name:</label>
            <input type="text" id="service_name" name="service_name" placeholder="Enter service name" required>
            <label for="service_type"><i class="fas fa-list-alt"></i> Service Type:</label>
            <input type="text" id="service_type" name="service_type" placeholder="Enter service type" required>
            <label for="service_description"><i class="fas fa-file-alt"></i> Service Description:</label>
            <textarea id="service_description" name="service_description" rows="4" placeholder="Enter a brief description (max 300 characters)" required></textarea>
            <label for="room_type"><i class="fas fa-door-open"></i> Room Type:</label>
            <input type="text" id="room_type" name="room_type" placeholder="Enter room type" required>
            <label for="cost"><i class="fas fa-dollar-sign"></i> Cost:</label>
            <input type="number" id="cost" name="cost" step="0.01" placeholder="Enter cost" required>
            <label for="num_staff"><i class="fas fa-users"></i> Number of Staff:</label>
            <input type="number" id="num_staff" name="num_staff" min="1" placeholder="Enter number of staff required" required>
            <label for="itemImage"><i class="fas fa-image"></i> Choose Image:</label>
            <input type="file" name="itemImage" id="itemImage" accept="image/*" required>
            <button type="submit" name="submit"><i class="fas fa-save"></i> Add Service</button>
        </form>
        <div class="sidebar"> 
            <div class="module-box"><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>    
            <div class="module-box"><a href="edit_services.php"><i class="fas fa-edit"></i> Edit Service</a></div>
        </div>
    </div>
</body>
</html>



