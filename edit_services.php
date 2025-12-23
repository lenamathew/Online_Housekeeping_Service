<?php
include 'db_connection.php';

// Check if the service_id is provided via GET
if (isset($_POST['service_id'])) {
    $service_id = $_POST['service_id'];

    // Fetch the service details from the database
    $result = mysqli_query($conn, "SELECT * FROM servicecategory WHERE Service_id = '$service_id'");

    // Check if the service exists
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Service not found.");
    }
} else {
    die("No service ID provided.");
}

include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service</title>
    <link rel="stylesheet" href="view_delete_staff.css">
</head>
<body>

<div class="container">
    <h2>Edit Service Information</h2>
    <form action="update_service.php" method="POST">
        <!-- Hidden Field for Service ID -->
        <input type="hidden" name="service_id" value="<?php echo $row['Service_id']; ?>">

        <label for="service_name">Service Name:</label>
        <input type="text" id="service_name" name="service_name" value="<?php echo htmlspecialchars($row['Service_Name']); ?>" required>

        <label for="service_type">Service Type:</label>
        <input type="text" id="service_type" name="service_type" value="<?php echo htmlspecialchars($row['Service_Type']); ?>" required>

        <label for="service_description">Service Description:</label>
        <textarea id="service_description" name="service_description" rows="4" required><?php echo htmlspecialchars($row['Service_description']); ?></textarea>

        <label for="cost">Cost:</label>
        <input type="number" id="cost" name="cost" value="<?php echo htmlspecialchars($row['Cost']); ?>" step="0.01" required>

        <label for="num_staff">Number of Staff:</label>
        <input type="number" id="num_staff" name="num_staff" value="<?php echo htmlspecialchars($row['num_staff']); ?>" required>

        <label for="image_url">Image URL:</label>
        <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($row['image_url']); ?>" required>

        <button type="submit">Update Service</button>
    </form>
</div>

</body>
</html>
