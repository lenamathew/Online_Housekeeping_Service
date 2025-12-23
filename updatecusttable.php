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
    $number = $_POST['number'];

     if(!preg_match('/^\d{10}$/',$number))
    {
      echo "<script>alert('Need to enter a 10 digit number.'); window.location.href = 'edit_cust.php'</script>";
      exit();
    }
    // Update the user's details in the database
    $query = "UPDATE register SET 
                First_Name = '$fname', 
                Last_Name = '$lname', 
                Username = '$username', 
                Password = '$password', 
                Email = '$email',
                Number='$number'
              WHERE Username = '$username'";
    if (mysqli_query($conn, $query)) {
        echo "Customer updated successfully.";
        header("Location: edit_cust.php");  // Redirect to the view cust page
        exit();
    } else {
        echo "Error updating user: " . mysqli_error($conn);
    }
}

?>

</body>
</html>

