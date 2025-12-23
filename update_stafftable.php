<?php 

include 'db_connection.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the data from the form
    $user_id = $_POST['user_id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // Update the user's details in the database
    $query = "UPDATE staff SET 
                first_name = '$fname', 
                last_name = '$lname', 
                username = '$username', 
                password = '$password', 
                Email = '$email', 
                Role = '$role' 
              WHERE username = '$username'";

    if (mysqli_query($conn, $query)) {
        echo "User updated successfully.";
        header("Location: edit_staff.php");  // Redirect to the view staff page
        exit();
    } else {
        echo "Error updating user: " . mysqli_error($conn);
    }
}


?>

</body>
</html>

