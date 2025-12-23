<?php
include 'db_connection.php';

// Check if the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $service_id = $_POST['service_id'];
    $service_name = $_POST['service_name'];
    $service_type = $_POST['service_type'];
    $service_description = $_POST['service_description'];
    $cost = $_POST['cost'];
    $num_staff = $_POST['num_staff'];
    $image_url = $_POST['image_url'];

    // Update the service details in the database
    $query = "UPDATE servicecategory SET Service_Name = '$service_name', Service_Type = '$service_type', 
              Service_description = '$service_description', Cost = '$cost', num_staff = '$num_staff', 
              image_url = '$image_url' WHERE Service_id = '$service_id'";

    if (mysqli_query($conn, $query)) {
        echo "Service updated successfully!";
        // Optionally, redirect after successful update
        header("Location: view_edit_service.php"); // Go back to the services list
        exit();
    } else {
        echo "Error updating service: " . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
