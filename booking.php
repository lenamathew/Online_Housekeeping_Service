<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $db = "project_work";
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get form data
    $customer_id = $_SESSION['user_id']; // Assuming user_id is stored in the session
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $scheduled_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $scheduled_time = mysqli_real_escape_string($conn, $_POST['booking_time']);
    $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);
    
    // Check if customer exists
    $customerCheckQuery = "SELECT id FROM register WHERE id = '$customer_id'";
    $customerCheckResult = mysqli_query($conn, $customerCheckQuery);
    if (!$customerCheckResult || mysqli_num_rows($customerCheckResult) == 0) {
        echo '<script>alert("Invalid customer ID. Please log in again."); window.location.href = "login.php";</script>';
        exit;
    }

    // Fetch cart details for the user
    $cart_sql = "SELECT c.*, ss.Num_Staff 
                 FROM cart c 
                 LEFT JOIN service_sizes ss ON c.Service_id = ss.Service_ID AND c.Size_Id = ss.Size_ID
                 WHERE c.customer_id = '$customer_id'";
    $cart_result = mysqli_query($conn, $cart_sql);
    if (!$cart_result || mysqli_num_rows($cart_result) == 0) {
        echo '<script>alert("Your cart is empty."); window.location.href = "cart.php";</script>';
        exit;
    }

    // Loop through the cart and calculate the required number of staff for each service
    $staff_needed = 0; // Track the total number of staff required for this booking

    while ($cart_row = mysqli_fetch_assoc($cart_result)) {
        $num_staff = $cart_row['Num_Staff']; // Number of staff required for each service
        $quantity = $cart_row['Quantity']; // Quantity of the service in the cart
        $staff_needed += $num_staff * $quantity; // Increase staff requirement based on quantity
        
        // Fetch the required role for the service
        $roleQuery = "SELECT required_role FROM servicecategory WHERE Service_id = '" . $cart_row['Service_id'] . "'";
        $roleResult = mysqli_query($conn, $roleQuery);
        if ($roleResult && mysqli_num_rows($roleResult) > 0) {
            $roleRow = mysqli_fetch_assoc($roleResult);
            $required_role = $roleRow['required_role'];

            // Find available staff with the required role for the scheduled date
            $staffQuery = "SELECT User_id FROM staff WHERE Role = '$required_role' AND availability = 1 LIMIT $num_staff";
            $staffResult = mysqli_query($conn, $staffQuery);

            if ($staffResult && mysqli_num_rows($staffResult) >= $num_staff) {
                // Assign staff to this service and mark them as unavailable for the scheduled date
                while ($staffRow = mysqli_fetch_assoc($staffResult)) {
                    $staff_id = $staffRow['User_id'];

                    // Insert staff assignment for the booking
                    $assignQuery = "INSERT INTO booking (customer_id, Address, Scheduled_date, scheduled_time, service_id, staff_id) 
                                    VALUES ('$customer_id', '$address', '$scheduled_date', '$scheduled_time', '" . $cart_row['Service_id'] . "', '$staff_id')";
                    mysqli_query($conn, $assignQuery);
                
                    // Mark staff as unavailable for the scheduled date
                    $updateStaffQuery = "UPDATE staff SET availability = 0 WHERE User_id = '$staff_id'";
                    mysqli_query($conn, $updateStaffQuery);
                }
            } else {
                echo '<script>alert("Not enough staff available for your booking."); window.location.href = "booking.php";</script>';
                exit;
            }
        } else {
            echo '<script>alert("Service role not defined for the service."); window.location.href = "booking.php";</script>';
            exit;
        }
    }

    // Insert the booking information into the booking table after staff has been assigned
    $sql = "INSERT INTO booking (customer_id, Address, Scheduled_date, scheduled_time, service_id) 
            VALUES ('$customer_id', '$address', '$scheduled_date', '$scheduled_time', '$service_id')";
    
    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("Booking successful and staff assigned!"); window.location.href = "booking.php";</script>';
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    // Show the form if the request method is not POST
    echo '<div class="booking-container">
            <h1>Booking Form</h1>
            <form method="POST" action="">
                <label for="booking-date">Select a Date:</label>
                <input type="text" id="booking-date" name="booking_date" required>
                <label for="booking-time">Select a Time:</label>
                <input type="time" id="booking-time" name="booking_time" required>
                <label for="address">Enter Address:</label>
                <input type="text" id="address" name="address" required>
                <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">

                <button type="submit">Submit Booking</button>
            </form>
        </div>';
}
?>

<!-- Include Flatpickr CSS -->
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<!-- Your custom CSS (if you need it) -->
<link rel="stylesheet" href="styles.css">
<!-- Include Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    // Initialize flatpickr for the date input field
    flatpickr("#booking-date", {
        minDate: "today"  // Prevents selecting past dates
    });
</script>

