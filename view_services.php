<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View and Delete Services</title>
    <link rel="stylesheet" href="view_service.css">
</head>
<body>

    <div class="container">
        <h1>View Services</h1>
        
        <table class="services-table">
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Room Type</th>
                    <th>Cost</th>
                    <th>Staff</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'db_connection.php';

                // Fetch services from the database
                $query = "SELECT * FROM servicecategory";
                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['Service_Name']}</td>
                            <td>{$row['Service_Type']}</td>
                            <td>{$row['Service_description']}</td>
                            <td>{$row['Room_Type']}</td>
                            <td>{$row['Cost']}</td>
                            <td>{$row['Num_Staff']}</td>
                            <td><img src='{$row['image_url']}' alt='Service Image' class='service-image'></td>
                            <td>
                                <form action='delete_service.php' method='POST' onsubmit='return confirm(\"Are you sure?\");'>
                                    <input type='hidden' name='id' value='{$row['Service_id']}'>
                                    <button type='submit' class='delete-button'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No services found.</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>