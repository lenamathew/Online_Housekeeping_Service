<?php
// Database configuration
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_work";

// Establish database connection
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully<br>";

    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS project_work";
    
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully<br>";
    } else {
        echo "Error creating database: " . $conn->error . "<br>";
    }

    // Select the new database
    $conn->select_db("project_work");
}



// Insert data if form is submitted
if (isset($_POST["submit"])) {
    // Sanitize inputs
    $firstName = mysqli_real_escape_string($conn, $_POST['First_Name']);
    $lastName = mysqli_real_escape_string($conn, $_POST['Last_Name']);
    $Username = mysqli_real_escape_string($conn, $_POST['Username']);
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT); // Secure password storage
    $Email = mysqli_real_escape_string($conn, $_POST['Email']);
    $Number = mysqli_real_escape_string($conn, $_POST['Number']);

    // Insert query
    $insert_sql = "INSERT INTO register (First_Name, Last_Name, Username, Password, Email, Number) 
                   VALUES ('$firstName', '$lastName', '$Username', '$Password', '$Email', '$Number')";
    
    if ($conn->query($insert_sql) === TRUE) {
        echo "<br>Form submitted successfully";
    } else {
        echo "<br>Error submitting form: " . $conn->error;
    }
}

// Close connection
$conn->close();
