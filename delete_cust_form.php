<html>
<head>
<link rel="stylesheet" href="staff_form.css">

</head>

</html>


<?php

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error);
}

// Deleting a user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve username from POST data
    $username = $_POST['Username']; 

    // Check if username is received correctly
    if (empty($username)) {
        die("Error: Username is not provided.");
    }

    // Prepare the delete statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM register WHERE Username = ?");
    $stmt->bind_param("s", $username);

    // Execute the query and check for errors
    if ($stmt->execute()) {
        // Check if any row was affected
        if ($stmt->affected_rows > 0) {
            echo "<script type='text/javascript'>
                alert('User deleted successfully');
                window.location.href = 'my_dash.php';
              </script>";
        } else {
            echo "Error: User not found.";
        }
    } else {
        echo "Error executing query: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request method.";
}

$conn->close();
?>