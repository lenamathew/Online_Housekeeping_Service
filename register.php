



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up Form</title>
  <link rel="stylesheet" href="reg_style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <script>
    // Function to show alert and hide the wrapper after successful registration
    //function showAlert() {
      //alert("Registered successfully1");
      //header("Location: home.html");
      //  exit(); 
      //document.querySelector('.wrapper').style.display = 'none';
    //}
  </script>
</head>
<body>
  <div class="wrapper">
    <form action="register.php" method="post">
      <h1>Sign Up</h1>
      <div class="input-box">
        <input type="text" placeholder=" First Name" required name="First_Name">
      </div>
      <div class="input-box">
        <input type="text" placeholder=" Last Name" required name="Last_Name">
      </div>
      <div class="input-box">
        <input type="text" placeholder=" Username" required name="Username">
      </div>
      <div class="input-box">
        <input type="password" placeholder="Password" required name="Password">
        <i class='bx bx-lock-alt'></i>
      </div>
      <div class="input-box">
        <input type="email" placeholder="Email" required name="Email">
        <i class='bx bx-envelope'></i>
      </div>
      <div class="input-box">
        <input type="tel" placeholder="Phone Number" name="Phone_Number" min="10" max="10" required>
        <i class='bx bx-phone'></i>
      </div>
      <button type="submit" class="btn">Register</button>
    </form>
    
  </div>
  <a href="home.html" class="back-to-home">Back to Home</a>
<?php
  include "headers.php";
  // Database connection setup
  $dbhost = "localhost";
  $dbuser = "root";
  $dbpass = "";
  $db = "project_work";
  $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);
  if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error);
  }
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = mysqli_real_escape_string($conn, $_POST['First_Name']);
    $lastName = mysqli_real_escape_string($conn, $_POST['Last_Name']);
    $userName = mysqli_real_escape_string($conn, $_POST['Username']);
    $password = mysqli_real_escape_string($conn, $_POST['Password']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $phoneNumber = mysqli_real_escape_string($conn, $_POST['Phone_Number']);
    if(!preg_match('/^\d{10}$/',$phoneNumber))
    {
      echo "<script>alert('Need to enter a 10 digit number.'); window.location.href = 'login.php';</script>";
    }
    // Check if the email or username already exists in the database
    $check_sql = "SELECT * FROM register WHERE Email = '$email' OR Username = '$userName'";
    $result = $conn->query($check_sql);
    if ($result->num_rows > 0) {
      // If user exists, show alert and redirect to login page
      echo "<script>alert('This email or username is already registered. Please login.'); window.location.href = 'login.php';</script>";
    } else {
      // Proceed to insert the new user into the database
      $password = password_hash($password, PASSWORD_DEFAULT); // Hash the password before storing
      $insert_sql = "INSERT INTO register (First_Name, Last_Name, Username, Password, Email, Number)
                     VALUES ('$firstName', '$lastName', '$userName', '$password', '$email', '$phoneNumber')";
      if ($conn->query($insert_sql) === TRUE) {
        echo "<script>alert('Registered successfully!'); window.location.href = 'home.html';</script>";
      } else {
        echo "<br>Error: " . $conn->error; // Show any SQL errors
      }
    }
  }
  $conn->close();
?>

