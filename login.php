<?php
// Start the session to track the user's login status
session_start();

include 'headers.php';

// Database connection setup
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
 include "headers.php";
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data to prevent SQL injection
    $userName = mysqli_real_escape_string($conn, $_POST['Username']);
    $password = mysqli_real_escape_string($conn, $_POST['Password']);

    // First, check the 'register' table (for customers)
    $check_sql = "SELECT * FROM register WHERE Username = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $userName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User exists in 'register' table (customer), now verify the password using hashed password
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['Password'])) {
            // Password is correct, set session and redirect to customer page
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['Username'];
            $_SESSION['role'] = 'customer';
            header("Location: home.php");
            echo "<script>alert('You have logged in successfully.'); window.location.href = 'home.php?';</script>";
            exit();
        } else {
            // Incorrect password for customer
            echo "<script>alert('Incorrect password for customer. Please try again.'); window.location.href = 'login.php';</script>";
        }
    } else {
        // User not found in 'register', check 'staff' table for staff login
        $check_sql_staff = "SELECT * FROM staff WHERE username = ?";
        $stmt = $conn->prepare($check_sql_staff);
        $stmt->bind_param("s", $userName);
        $stmt->execute();
        $result_staff = $stmt->get_result();

        if ($result_staff->num_rows > 0) {
            // User found in 'staff' table, now verify the password (no hashing for staff)
            $staff = $result_staff->fetch_assoc();
            if ($password == $staff['password']) {
                // Password is correct for staff
                $_SESSION['user_id'] = $staff['id'];
                $_SESSION['username'] = $staff['username'];
                $_SESSION['role'] = 'staff';  // Set the session role as 'staff'
                header("Location: staff_dashboard.php");  // Redirect to staff dashboard
                exit();
            } else {
                // Incorrect password for staff
                echo "<script>alert('Incorrect password for staff. Please try again.'); window.location.href = 'login.php';</script>";
            }
        } else {
            // User not found in 'staff', check 'admin' table for admin login
            $check_sql_admin = "SELECT * FROM admin WHERE username = ?";
            $stmt = $conn->prepare($check_sql_admin);
            $stmt->bind_param("s", $userName);
            $stmt->execute();
            $result_admin = $stmt->get_result();

            if ($result_admin->num_rows > 0) {
                // User found in 'admin' table, now verify the password (no hashing for admin)
                $admin = $result_admin->fetch_assoc();
                if ($password == $admin['password']) {
                    // Password is correct for admin
                    $_SESSION['user_id'] = $admin['id'];
                    $_SESSION['username'] = $admin['username'];
                    $_SESSION['role'] = 'admin';  // Set the session role as 'admin'
                    header("Location: my_dash.php");  // Redirect to admin dashboard
                    exit();
                } else {
                    // Incorrect password for admin
                    echo "<script>alert('Incorrect password for admin. Please try again.'); window.location.href = 'login.php';</script>";
                }
            } else {
                // User not found in 'register', 'staff', or 'admin', show invalid credentials error
                echo "<script>alert('Invalid username or password. Please try again.'); window.location.href = 'login.php';</script>";
            }
        }
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="wrapper">
        <form action="login.php" method="POST">
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" name="Username" required>
                 <i class='bx bx-user'></i>
            </div>
            <div class="input-box">
                <input type="password" placeholder="Password" name="Password" required>
                <i class='bx bx-lock-alt'></i>
            </div>
            
            <button type="submit" class="btn">Login</button>
            <div class="register-link">
                <p>Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </form>
    </div>
</body>
</html>