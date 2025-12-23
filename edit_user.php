<?php
include 'db_connection.php';

// Check if the user_id is provided via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = $_POST['username'];

    // Fetch user details from the database
    $result = mysqli_query($conn, "SELECT * FROM staff WHERE username = '$user_name'");

    // Check if the user exists
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("User not found.");
    }
} else {
    die("No user name provided.");
}
include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff</title>
    <link rel="stylesheet" href="view_delete_staff.css">
    
</head>
<body>

    <!-- Sidebar and Header (can be included as in the previous page) -->

    <div class="container">
        <h2>Edit Staff Information</h2>
        <form action="update_stafftable.php" method="POST">
            <!-- Hidden Field for User ID -->
            <input type="hidden" name="user_id" value="<?php echo $row['User_id']; ?>">

            <label for="fname">First Name:</label>
            <input type="text" id="fname" name="fname" value="<?php echo $row['first_name']; ?>" required>

            <label for="lname">Last Name:</label>
            <input type="text" id="lname" name="lname" value="<?php echo $row['last_name']; ?>" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo $row['username']; ?>" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" value="<?php echo $row['password']; ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $row['Email']; ?>" required>

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="staff" <?php echo ($row['Role'] == 'staff') ? 'selected' : ''; ?>>Staff</option>
                <!-- You can add more roles here if needed -->
            </select>

            <button type="submit">Update</button>
        </form>
    </div>
  </body>
  </html>